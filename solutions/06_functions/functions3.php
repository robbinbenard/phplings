<?php

declare(strict_types=1);

// functions3
//
// Functions do not see the variables around them. A closure written with
// `function` has to import what it needs with `use`.

$factor = 3;

$triple = function (int $number) use ($factor): int {
    return $number * $factor;
};

// ---- checks: no need to change anything below this line ----
assert_same(12, $triple(4));
