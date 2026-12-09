<?php

declare(strict_types=1);

namespace Phplings;

/** Runs one PHP file in a separate process. It passes when PHP exits with code 0. */
final class Runner
{
    private const MAX_OUTPUT = 64 * 1024;

    public function __construct(
        private readonly string $root,
        private readonly float $timeout = 10.0,
    ) {
    }

    public function run(string $file): Result
    {
        if (!is_file($file)) {
            return new Result(false, "File not found: $file\n");
        }

        $command = [
            PHP_BINARY,
            '-d', 'display_errors=1',
            '-d', 'log_errors=0',
            '-d', 'error_reporting=-1',
            '-d', 'html_errors=0',
            '-d', 'zend.assertions=1',
            '-d', 'auto_prepend_file=' . __DIR__ . '/prelude.php',
            $file,
        ];
        $descriptors = [
            0 => ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'r'],
            1 => ['pipe', 'w'],
            2 => ['redirect', 1],
        ];

        $process = proc_open($command, $descriptors, $pipes, dirname($file));
        if ($process === false) {
            return new Result(false, "Could not start PHP.\n");
        }

        stream_set_blocking($pipes[1], false);
        $output = '';
        $timedOut = false;
        $deadline = microtime(true) + $this->timeout;

        while (!feof($pipes[1])) {
            if (microtime(true) >= $deadline) {
                $timedOut = true;
                proc_terminate($process, 9);
                break;
            }

            $read = [$pipes[1]];
            $write = $except = null;
            if (@stream_select($read, $write, $except, 0, 200_000) > 0) {
                $chunk = (string) fread($pipes[1], 8192);
                if (strlen($output) < self::MAX_OUTPUT) {
                    $output .= $chunk;
                }
            }
        }

        fclose($pipes[1]);
        $exitCode = proc_close($process);

        if (strlen($output) >= self::MAX_OUTPUT) {
            $output = substr($output, 0, self::MAX_OUTPUT) . "\n... (output truncated)\n";
        }
        if ($timedOut) {
            $output .= "\nTimed out after {$this->timeout} seconds. Is there an infinite loop?\n";
        }

        // Shorter, relative paths make PHP's own error messages easier to read.
        $output = str_replace($this->root . '/', '', $output);

        return new Result(!$timedOut && $exitCode === 0, $output, $timedOut);
    }
}
