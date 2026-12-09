<?php

declare(strict_types=1);

// functions6
//
// Existing functions are values too. Write the name followed by `(...)`,
// three literal dots, to get a Closure you can store or pass around:
//
//   $length = strlen(...);
//   $length('abc');   // 3

// TODO: make $upper a Closure for the built-in strtoupper() function.
$upper = null;

// ---- checks: no need to change anything below this line ----
assert_true($upper instanceof Closure);
assert_same('PHP', $upper('php'));
assert_same(['A', 'B'], array_map($upper, ['a', 'b']));
