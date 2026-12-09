<?php

declare(strict_types=1);

// types4
//
// Sometimes a function can return more than one type. A union type lists
// them with a `|` in between, for example `int|string`.

// TODO: to_number() returns an int or a float, but its return type only
//       allows int. Change the return type so that both are allowed.

/** Turns numeric text into a number: "42" becomes 42 and "1.5" becomes 1.5. */
function to_number(string $text): int
{
    // str_contains() tells you whether the first string contains the second.
    if (str_contains($text, '.')) {
        return (float) $text;
    }

    return (int) $text;
}

// ---- checks: no need to change anything below this line ----
assert_same(42, to_number('42'));
assert_same(1.5, to_number('1.5'));
