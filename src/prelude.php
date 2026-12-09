<?php

declare(strict_types=1);

// Loaded in front of every exercise (auto_prepend_file). It provides the
// assert_* helpers and turns every warning, notice and deprecation into a
// failure, so an exercise only passes when it runs completely clean.

final class PhplingsAssertionFailed extends Exception
{
}

function __phplings_format(mixed $value): string
{
    if ($value instanceof UnitEnum) {
        return $value::class . '::' . $value->name;
    }
    if (is_object($value)) {
        return 'object(' . get_debug_type($value) . ')';
    }
    if (is_array($value)) {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);

        return $json === false ? 'array' : $json;
    }

    return var_export($value, true);
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected === $actual) {
        return;
    }

    throw new PhplingsAssertionFailed(
        ($message !== '' ? $message . "\n" : '')
        . '  expected: ' . __phplings_format($expected) . "\n"
        . '  actual:   ' . __phplings_format($actual)
    );
}

function assert_true(mixed $condition, string $message = ''): void
{
    if ($condition === true) {
        return;
    }

    throw new PhplingsAssertionFailed(
        $message !== '' ? $message : '  expected true, got ' . __phplings_format($condition)
    );
}

/**
 * @param class-string<Throwable> $class
 */
function assert_throws(string $class, callable $callback, string $message = ''): void
{
    try {
        $callback();
    } catch (Throwable $thrown) {
        if ($thrown instanceof $class) {
            return;
        }

        throw new PhplingsAssertionFailed(
            ($message !== '' ? $message . "\n" : '')
            . "  expected: $class to be thrown\n"
            . '  actual:   ' . $thrown::class . ' (' . $thrown->getMessage() . ')'
        );
    }

    throw new PhplingsAssertionFailed(
        ($message !== '' ? $message . "\n" : '')
        . "  expected: $class to be thrown\n"
        . '  actual:   nothing was thrown'
    );
}

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if ((error_reporting() & $severity) === 0) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(static function (Throwable $e): void {
    if ($e instanceof PhplingsAssertionFailed) {
        $line = null;
        foreach ($e->getTrace() as $frame) {
            if (isset($frame['file'], $frame['line']) && $frame['file'] !== __FILE__) {
                $line = $frame['line'];
                break;
            }
        }
        echo "\nAssertion failed" . ($line !== null ? " on line $line" : '') . ":\n" . $e->getMessage() . "\n";
        exit(1);
    }

    $kind = $e instanceof ErrorException ? 'PHP error' : 'Uncaught ' . $e::class;
    echo "\n$kind: " . $e->getMessage() . "\n  at " . basename($e->getFile()) . ':' . $e->getLine() . "\n";
    exit(1);
});
