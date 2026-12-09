<?php

declare(strict_types=1);

namespace Phplings;

/** Interactive mode: re-runs the current exercise whenever its file is saved. */
final class Watch
{
    private ?string $sttyState = null;

    public function __construct(
        private readonly Exercises $exercises,
        private readonly State $state,
        private readonly Runner $runner,
        private readonly Term $term,
    ) {
    }

    public function run(): int
    {
        $exercise = $this->exercises->current($this->state);
        if ($exercise === null) {
            $this->congratulate();

            return 0;
        }
        $this->state->setCurrent($exercise->name);

        if (!stream_isatty(STDIN)) {
            // Not interactive (piped, CI): run the current exercise once.
            $result = $this->runner->run($exercise->path());
            $this->render($exercise, $result, false, '');

            return $result->passed ? 0 : 1;
        }

        $this->enterRawMode();

        $showHint = false;
        $notice = '';
        $result = $this->runner->run($exercise->path());
        $stamp = $this->stamp($exercise);
        $this->render($exercise, $result, $showHint, $notice);

        while (true) {
            $key = $this->poll(0.25);

            if ($key === null) {
                $now = $this->stamp($exercise);
                if ($now === $stamp) {
                    continue;
                }
                $stamp = $now;
                $notice = '';
                $result = $this->runner->run($exercise->path());
            } elseif ($key === 'q') {
                echo "\nBye! Run `phplings` again to continue where you left off.\n";

                return 0;
            } elseif ($key === 'h') {
                $showHint = !$showHint;
            } elseif ($key === 'r') {
                $notice = '';
                $result = $this->runner->run($exercise->path());
            } elseif ($key === 'l') {
                $this->term->clear();
                echo $this->listing($exercise), "\n", $this->term->dim('Press any key to go back.'), "\n";
                while ($this->poll(1.0) === null) {
                    // wait for a key
                }
            } elseif ($key === 'n') {
                if (!$result->passed) {
                    $notice = 'This exercise does not pass yet, so you cannot move on.';
                } else {
                    $this->state->setDone($exercise->name);
                    $exercise = $this->exercises->nextPending($this->state, $exercise);
                    if ($exercise === null) {
                        $this->term->clear();
                        $this->congratulate();

                        return 0;
                    }
                    $this->state->setCurrent($exercise->name);
                    $showHint = false;
                    $notice = '';
                    $result = $this->runner->run($exercise->path());
                    $stamp = $this->stamp($exercise);
                }
            } else {
                continue;
            }

            $this->render($exercise, $result, $showHint, $notice);
        }
    }

    public function listing(?Exercise $current): string
    {
        $lines = [];
        foreach ($this->exercises->all() as $exercise) {
            if ($this->state->isDone($exercise->name)) {
                $marker = $this->term->green('✓');
            } elseif ($exercise === $current) {
                $marker = $this->term->yellow('→');
            } else {
                $marker = ' ';
            }
            $lines[] = sprintf(' %s %-14s %s', $marker, $exercise->name, $this->term->dim($exercise->relativePath()));
        }
        $all = $this->exercises->all();
        $lines[] = '';
        $lines[] = $this->term->progress($this->exercises->doneCount($this->state), count($all));

        return implode("\n", $lines);
    }

    private function render(Exercise $exercise, Result $result, bool $showHint, string $notice): void
    {
        $t = $this->term;
        $t->clear();

        echo $t->bold('phplings'), ' · ', $t->cyan($exercise->relativePath()), "\n\n";

        $output = rtrim($result->output);
        if ($output !== '') {
            echo $output, "\n\n";
        }

        if ($result->passed) {
            echo $t->green("✓ {$exercise->name} passes!"), "\n";
            echo "  Compare with ", $t->cyan($exercise->relativeSolutionPath()), ", then press ", $t->bold('n'), " for the next exercise.\n";
        } else {
            echo $t->red("✗ {$exercise->name} does not pass yet."), " Edit the file and save it to try again.\n";
        }

        if ($showHint) {
            echo "\n", $t->yellow('Hint: '), wordwrap($exercise->hint, 78, "\n      "), "\n";
        }
        if ($notice !== '') {
            echo "\n", $t->yellow($notice), "\n";
        }

        $total = count($this->exercises->all());
        echo "\n", $t->progress($this->exercises->doneCount($this->state), $total), "\n";

        if (stream_isatty(STDIN)) {
            $enter = $this->sttyState === null ? ' (then Enter)' : '';
            echo $t->dim("n: next · h: hint · l: list · r: run again · q: quit$enter"), "\n";
        }
    }

    private function congratulate(): void
    {
        $total = count($this->exercises->all());
        echo $this->term->green("🎉 All $total exercises done. You finished phplings!"), "\n\n";
        echo "Want to start over? Run `phplings reset --all`.\n";
    }

    /** Changes when the file is saved. */
    private function stamp(Exercise $exercise): string
    {
        clearstatcache(true, $exercise->path());

        return @filemtime($exercise->path()) . ':' . @filesize($exercise->path());
    }

    /** Waits up to $seconds for a key press. Returns the lowercased key, or null. */
    private function poll(float $seconds): ?string
    {
        $read = [STDIN];
        $write = $except = null;
        $ready = @stream_select($read, $write, $except, (int) $seconds, (int) (fmod($seconds, 1) * 1_000_000));
        if ($ready === false || $ready === 0) {
            return null;
        }

        $input = fread(STDIN, 64);
        if ($input === false || $input === '') {
            return 'q'; // stdin was closed
        }

        $input = strtolower(trim($input));

        return $input === '' ? null : $input[0];
    }

    /**
     * Read single key presses without waiting for Enter. Only done when we can
     * guarantee the terminal is restored afterwards, also after Ctrl-C;
     * otherwise keys are read line by line.
     */
    private function enterRawMode(): void
    {
        if (PHP_OS_FAMILY === 'Windows' || !function_exists('pcntl_signal') || !function_exists('shell_exec')) {
            return;
        }

        $state = shell_exec('stty -g 2>/dev/null');
        if (!is_string($state) || trim($state) === '') {
            return;
        }
        $this->sttyState = trim($state);

        register_shutdown_function(function (): void {
            shell_exec('stty ' . escapeshellarg((string) $this->sttyState) . ' 2>/dev/null');
        });
        pcntl_async_signals(true);
        foreach ([SIGINT, SIGTERM, SIGHUP] as $signal) {
            pcntl_signal($signal, static function (): never {
                echo "\n";
                exit(130);
            });
        }

        shell_exec('stty -icanon -echo min 1 2>/dev/null');
    }
}
