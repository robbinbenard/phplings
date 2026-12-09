<?php

declare(strict_types=1);

// functions5
//
// An arrow function is a short closure for a single expression. It sees the
// variables around it without needing `use`:
//
//   $greeting = 'Hi';
//   $greet = fn (string $name): string => "$greeting, $name";
//   $greet('Ada');   // 'Hi, Ada'
//
// You will use them a lot with functions such as array_map(), which calls a
// function on every element of an array.

$discount = 10;

// TODO: make $apply an arrow function that subtracts $discount from a price.
$apply = null;

// ---- checks: no need to change anything below this line ----
assert_true($apply instanceof Closure);
assert_same(90, $apply(100));
assert_same([90, 40], array_map($apply, [100, 50]));
