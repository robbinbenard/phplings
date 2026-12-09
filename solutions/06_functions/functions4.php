<?php

declare(strict_types=1);

// functions4
//
// Functions are values. `name(...)` turns an existing function into a
// Closure, and arrow functions capture the variables around them by value
// without needing `use`.

$upper = strtoupper(...);

$discount = 10;

$apply = fn (int $price): int => $price - $discount;

// ---- checks: no need to change anything below this line ----
assert_true($upper instanceof Closure);
assert_same(['A', 'B'], array_map($upper, ['a', 'b']));
assert_true($apply instanceof Closure);
assert_same([90, 40], array_map($apply, [100, 50]));
