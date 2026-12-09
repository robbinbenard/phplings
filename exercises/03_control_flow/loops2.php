<?php

declare(strict_types=1);

// loops2
//
// A for loop is the compact way to count. Its three parts, separated by
// semicolons, are: what to do before the first round, the condition to keep
// going, and what to do after every round.
//
//   for ($i = 1; $i <= 3; $i++) {
//       echo $i;   // 1, then 2, then 3
//   }

/** n! is 1 * 2 * 3 * ... * n. By definition, 0! is 1. */
function factorial(int $n): int
{
    $result = 1;

    // TODO: multiply $result by every number from 1 up to and including $n.

    return $result;
}

// ---- checks: no need to change anything below this line ----
assert_same(120, factorial(5));
assert_same(1, factorial(1));
assert_same(1, factorial(0));
assert_same(3628800, factorial(10));
