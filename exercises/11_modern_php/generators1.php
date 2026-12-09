<?php

declare(strict_types=1);

// generators1
//
// A generator produces its values one at a time, on demand, instead of
// building a whole array in memory first.

/** @return iterable<int> */
function countdown(int $from): iterable
{
    // TODO: yield $from, $from - 1, ... down to 1.
    return [];
}

// ---- checks: no need to change anything below this line ----
assert_true(countdown(3) instanceof Generator);
assert_same([3, 2, 1], iterator_to_array(countdown(3), false));
