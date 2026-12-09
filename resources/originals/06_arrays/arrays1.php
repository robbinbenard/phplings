<?php

declare(strict_types=1);

// arrays1
//
// An array with the keys 0, 1, 2, ... in order is called a list. `[] =`
// appends a value to the end:
//
//   $numbers = [1, 2];
//   $numbers[] = 3;   // [1, 2, 3]

$fruits = ['apple', 'banana'];

// TODO: append 'cherry' to the list.

// ---- checks: no need to change anything below this line ----
assert_same(3, count($fruits));
assert_same('cherry', $fruits[2]);
