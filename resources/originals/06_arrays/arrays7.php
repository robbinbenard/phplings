<?php

declare(strict_types=1);

// arrays7
//
// PHP has a sort function for every taste. All of them sort the array you
// pass in place (by reference) and return true, not the sorted array.
//
//   sort()  / rsort()   by value, low to high / high to low; drops the keys
//   asort() / arsort()  by value, but every key stays with its value
//   ksort() / krsort()  by key

$scores = ['ada' => 36, 'bob' => 30, 'cy' => 25];

// TODO: sort by score, lowest first, but keep the names.
sort($scores);

$prices = ['tea' => 200, 'coffee' => 250, 'cake' => 400];

// TODO: sort by product name.
$prices = sort($prices);

// ---- checks: no need to change anything below this line ----
assert_same(['cy' => 25, 'bob' => 30, 'ada' => 36], $scores);
assert_same(['cake' => 400, 'coffee' => 250, 'tea' => 200], $prices);
