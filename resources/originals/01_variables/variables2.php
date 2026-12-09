<?php

declare(strict_types=1);

// variables2
//
// A constant is a name for a value that never changes. Constants are written
// without a `$`, by convention in UPPER_CASE:
//
//   const MAX_SIZE = 10;
//   echo MAX_SIZE;   // 10

// TODO: define a constant MAX_ATTEMPTS with the value 3.

function attempts_left(int $used): int
{
    return MAX_ATTEMPTS - $used;
}

// ---- checks: no need to change anything below this line ----
assert_same(3, MAX_ATTEMPTS);
assert_same(1, attempts_left(2));
