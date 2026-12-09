<?php

declare(strict_types=1);

// functions4
//
// A function without a name, stored in a variable, is a closure. Like any
// function it does not see the variables around it; list the ones it needs
// after `use`:
//
//   $greeting = 'Hi';
//   $greet = function (string $name) use ($greeting): string {
//       return "$greeting, $name";
//   };
//   $greet('Ada');   // 'Hi, Ada'

$factor = 3;

// TODO: let the closure use $factor.
$triple = function (int $number): int {
    return $number * $factor;
};

// ---- checks: no need to change anything below this line ----
assert_same(12, $triple(4));
