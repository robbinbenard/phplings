<?php

declare(strict_types=1);

// exceptions4
//
// Not everything that gets thrown is an Exception. Mistakes that PHP itself
// detects, like a TypeError or dividing by zero, are Errors. Both implement
// the Throwable interface, but `catch (Exception)` does not catch an Error.
//
// One catch block can handle several types: `catch (OneType | OtherType $e)`.

/** "10/2" gives 5. Anything that is not a valid ratio gives null. */
function ratio(string $input): ?int
{
    try {
        $parts = explode('/', $input);
        if (count($parts) !== 2 || !ctype_digit($parts[0]) || !ctype_digit($parts[1])) {
            throw new InvalidArgumentException("Not a ratio: $input");
        }

        return intdiv((int) $parts[0], (int) $parts[1]);
    } catch (InvalidArgumentException | DivisionByZeroError) {
        return null;
    }
}

// ---- checks: no need to change anything below this line ----
assert_same(5, ratio('10/2'));
assert_same(null, ratio('ten'));
assert_same(null, ratio('1/0'));
