<?php

declare(strict_types=1);

namespace Phplings;

use Throwable;

final class Cli
{
    private Exercises $exercises;
    private State $state;
    private Runner $runner;
    private Term $term;

    public function __construct(private readonly string $root)
    {
    }

    /** @param list<string> $args */
    public function run(array $args): int
    {
        $this->term = new Term();

        try {
            $this->exercises = new Exercises($this->root);
        } catch (Throwable $e) {
            fwrite(STDERR, 'phplings: ' . $e->getMessage() . "\n");

            return 1;
        }
        $this->state = new State($this->root . '/.phplings-state.json');
        $this->runner = new Runner($this->root);

        $command = $args[0] ?? 'watch';
        $argument = $args[1] ?? null;

        return match ($command) {
            'watch' => $this->watch()->run(),
            'run' => $this->runOne($argument),
            'hint' => $this->hint($argument),
            'list' => $this->list(),
            'check' => $this->check(),
            'reset' => $this->reset($argument),
            'dev-check' => $this->devCheck(),
            'help', '--help', '-h' => $this->help(),
            default => $this->unknown($command),
        };
    }

    private function watch(): Watch
    {
        return new Watch($this->exercises, $this->state, $this->runner, $this->term);
    }

    private function runOne(?string $name): int
    {
        $exercise = $this->resolve($name);
        if ($exercise === null) {
            return 1;
        }

        $result = $this->runner->run($exercise->path());
        $output = rtrim($result->output);
        if ($output !== '') {
            echo $output, "\n\n";
        }
        echo $result->passed
            ? $this->term->green("✓ {$exercise->name} passes!")
            : $this->term->red("✗ {$exercise->name} does not pass yet.") . " ({$exercise->relativePath()})";
        echo "\n";

        return $result->passed ? 0 : 1;
    }

    private function hint(?string $name): int
    {
        $exercise = $this->resolve($name);
        if ($exercise === null) {
            return 1;
        }

        echo $this->term->yellow("Hint for {$exercise->name}: "), wordwrap($exercise->hint, 78), "\n";

        return 0;
    }

    private function list(): int
    {
        echo $this->watch()->listing($this->exercises->current($this->state)), "\n";

        return 0;
    }

    /** Runs every exercise and records which ones pass. */
    private function check(): int
    {
        $failed = 0;
        foreach ($this->exercises->all() as $exercise) {
            $passed = $this->runner->run($exercise->path())->passed;
            $this->state->setDone($exercise->name, $passed);
            $failed += $passed ? 0 : 1;
            echo ' ', $passed ? $this->term->green('✓') : $this->term->red('✗'), ' ', $exercise->name, "\n";
        }

        $total = count($this->exercises->all());
        echo "\n", $this->term->progress($total - $failed, $total), "\n";

        return $failed === 0 ? 0 : 1;
    }

    private function reset(?string $name): int
    {
        if ($name === null) {
            fwrite(STDERR, "Usage: phplings reset <exercise>   or   phplings reset --all\n");

            return 1;
        }

        if ($name === '--all') {
            $targets = $this->exercises->all();
        } else {
            $exercise = $this->resolve($name);
            if ($exercise === null) {
                return 1;
            }
            $targets = [$exercise];
        }

        foreach ($targets as $exercise) {
            if (!@copy($exercise->originalPath(), $exercise->path())) {
                fwrite(STDERR, "Could not restore {$exercise->relativePath()}\n");

                return 1;
            }
            $this->state->setDone($exercise->name, false);
        }
        if ($name === '--all') {
            $this->state->setCurrent(null);
        }

        echo count($targets) === 1
            ? "Reset {$targets[0]->relativePath()} to its original state.\n"
            : 'Reset all ' . count($targets) . " exercises and your progress.\n";

        return 0;
    }

    /**
     * For exercise authors: every solution must pass, and every untouched
     * exercise must fail (unless it is marked as starts_passing).
     */
    private function devCheck(): int
    {
        $problems = [];
        foreach ($this->exercises->all() as $exercise) {
            if (!is_file($exercise->path())) {
                $problems[] = "{$exercise->name}: missing {$exercise->relativePath()}";
            }
            if (!is_file($exercise->originalPath())) {
                $problems[] = "{$exercise->name}: missing original in resources/originals";
                continue;
            }

            $solution = $this->runner->run($exercise->solutionPath());
            if (!$solution->passed) {
                $problems[] = "{$exercise->name}: the solution does not pass\n" . rtrim($solution->output);
            }

            $original = $this->runner->run($exercise->originalPath());
            if ($original->passed !== $exercise->startsPassing) {
                $problems[] = "{$exercise->name}: the untouched exercise "
                    . ($original->passed ? 'already passes' : 'should pass but fails');
            }

            $problem = $this->checksProblem($exercise);
            if ($problem !== null) {
                $problems[] = "{$exercise->name}: $problem";
            }
        }

        foreach ($problems as $problem) {
            echo $this->term->red('✗ '), $problem, "\n";
        }
        if ($problems === []) {
            echo $this->term->green('✓ All ' . count($this->exercises->all()) . ' exercises and solutions are consistent.'), "\n";
        }

        return $problems === [] ? 0 : 1;
    }

    /**
     * The checks are the learner's contract: a solution that passes only
     * because its checks were changed proves nothing.
     */
    private function checksProblem(Exercise $exercise): ?string
    {
        $marker = '// ---- checks: no need to change anything below this line ----';
        $original = strstr((string) file_get_contents($exercise->originalPath()), $marker);
        if ($original === false) {
            return 'the original has no checks line';
        }

        $solution = is_file($exercise->solutionPath())
            ? strstr((string) file_get_contents($exercise->solutionPath()), $marker)
            : false;
        if ($solution !== $original) {
            return 'the checks in the solution differ from the original';
        }

        return null;
    }

    private function help(): int
    {
        echo <<<'TEXT'
            phplings - small exercises to get you used to reading and writing PHP

            Usage:
              phplings                  Watch mode: work through the exercises in order
              phplings run [name]       Run one exercise once (default: the current one)
              phplings hint [name]      Show the hint for an exercise
              phplings list             List all exercises and your progress
              phplings check            Run all exercises and record which ones pass
              phplings reset <name>     Restore an exercise to its original state
              phplings reset --all      Restore everything and start over
              phplings dev-check        For authors: verify exercises and solutions

            TEXT;

        return 0;
    }

    private function unknown(string $command): int
    {
        fwrite(STDERR, "Unknown command: $command\n\n");
        $this->help();

        return 1;
    }

    private function resolve(?string $name): ?Exercise
    {
        $exercise = $name === null ? $this->exercises->current($this->state) : $this->exercises->find($name);
        if ($exercise === null) {
            fwrite(STDERR, $name === null ? "All exercises are done.\n" : "No exercise named '$name'. Try `phplings list`.\n");
        }

        return $exercise;
    }
}
