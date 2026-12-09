<?php

declare(strict_types=1);

// types5
//
// In a condition, PHP treats these values as false: false, 0, 0.0, '', '0',
// null and the empty array. Everything else counts as true. That the string
// '0' is on the list catches everyone out once.
//
// When a value could be '0', compare it with exactly what you mean, using ===
// or its opposite !==:
//
//   if ($answer !== 'no') { ... }

/** A form field counts as filled in when it is anything but the empty string. */
function is_filled_in(string $value): bool
{
    // TODO: '0' should count as filled in.
    if ($value) {
        return true;
    }

    return false;
}

// ---- checks: no need to change anything below this line ----
assert_same(true, is_filled_in('hello'));
assert_same(true, is_filled_in(' '));
assert_same(true, is_filled_in('0'));
assert_same(false, is_filled_in(''));
