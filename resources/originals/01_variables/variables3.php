<?php

declare(strict_types=1);

// variables3
//
// Assigning an array to another variable copies it: changing the copy leaves
// the original alone. A reference (`&`) makes two names share one value.

$a = [1, 2, 3];

// TODO: make $b a reference to $a instead of a copy.
$b = $a;
$b[] = 4;

// ---- checks: no need to change anything below this line ----
assert_same([1, 2, 3, 4], $a);
