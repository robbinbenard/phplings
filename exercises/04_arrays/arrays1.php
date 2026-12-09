<?php

declare(strict_types=1);

// arrays1
//
// A PHP array with consecutive keys 0, 1, 2, ... is a list.

$fruits = ['apple', 'banana'];

// TODO: append 'cherry' to the list.

// ---- checks: no need to change anything below this line ----
assert_same(3, count($fruits));
assert_same('cherry', $fruits[2]);
