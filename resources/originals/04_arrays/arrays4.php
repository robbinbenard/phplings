<?php

declare(strict_types=1);

// arrays4
//
// Two bits of syntax that make working with arrays pleasant: destructuring
// takes an array apart, the spread operator `...` unpacks one into another.

$point = [3, 4];

// TODO: destructure $point into $x and $y.

$first = [1, 2];
$second = [3, 4];

// TODO: use the spread operator so that $all becomes [1, 2, 3, 4].
$all = [$first, $second];

// ---- checks: no need to change anything below this line ----
assert_same(3, $x);
assert_same(4, $y);
assert_same([1, 2, 3, 4], $all);
