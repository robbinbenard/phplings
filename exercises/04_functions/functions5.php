<?php

declare(strict_types=1);

// functions5
//
// Functions are values. `name(...)` turns an existing function into a
// Closure, and arrow functions capture the variables around them by value
// without needing `use`.

// TODO: make $upper a Closure for the built-in strtoupper function.
$upper = null;

$discount = 10;

// TODO: make $apply an arrow function that subtracts $discount from a price.
$apply = null;

// ---- checks: no need to change anything below this line ----
assert_true($upper instanceof Closure);
assert_same(['A', 'B'], array_map($upper, ['a', 'b']));
assert_true($apply instanceof Closure);
assert_same([90, 40], array_map($apply, [100, 50]));
