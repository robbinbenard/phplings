<?php

declare(strict_types=1);

// arrays9
//
// usort() sorts a list in place, using a function you give it to compare two
// elements, $a and $b. It returns a negative number when $a goes first, a
// positive number when $b goes first, and 0 when it doesn't matter.
//
// The spaceship operator `<=>` gives exactly that:
//
//   1 <=> 2   -1         2 <=> 2   0         3 <=> 2   1

$users = [
    ['name' => 'Bob', 'age' => 30],
    ['name' => 'Ada', 'age' => 36],
    ['name' => 'Cy', 'age' => 25],
];

// TODO: sort the users by age, youngest first.
usort($users, fn (array $a, array $b): int => 0);

// ---- checks: no need to change anything below this line ----
assert_same(['Cy', 'Bob', 'Ada'], array_column($users, 'name'));
