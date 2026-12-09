<?php

declare(strict_types=1);

// arrays5
//
// usort() sorts an array in place using your own comparison function.

$users = [
    ['name' => 'Bob', 'age' => 30],
    ['name' => 'Ada', 'age' => 36],
    ['name' => 'Cy', 'age' => 25],
];

// TODO: sort the users by age, youngest first.
usort($users, fn (array $a, array $b): int => 0);

// ---- checks: no need to change anything below this line ----
assert_same(['Cy', 'Bob', 'Ada'], array_column($users, 'name'));
