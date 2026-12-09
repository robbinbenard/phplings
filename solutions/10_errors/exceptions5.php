<?php

declare(strict_types=1);

// exceptions5
//
// When you turn a low-level exception into one of your own, pass the
// original along as the "previous" exception. Your callers get a message
// that makes sense to them, and whoever debugs it can still see the real
// cause with getPrevious(). Every exception constructor accepts it, as the
// third argument or by name: `previous: $e`.

final class InvalidDeadline extends RuntimeException
{
}

function parse_deadline(string $input): DateTimeImmutable
{
    try {
        return new DateTimeImmutable($input);
    } catch (Exception $e) {
        throw new InvalidDeadline("Not a valid deadline: $input", previous: $e);
    }
}

// ---- checks: no need to change anything below this line ----
assert_same('2025-01-31', parse_deadline('2025-01-31')->format('Y-m-d'));
assert_throws(InvalidDeadline::class, fn () => parse_deadline('someday'));

try {
    parse_deadline('someday');
} catch (InvalidDeadline $e) {
    assert_true($e->getPrevious() instanceof Exception, '  expected: the original exception as getPrevious()');
}
