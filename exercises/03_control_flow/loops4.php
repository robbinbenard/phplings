<?php

declare(strict_types=1);

// loops4
//
// foreach hands you a copy of each element. Changing that copy does not
// change the array. Put a `&` before the variable to get the element itself:
//
//   foreach ($names as &$name) {
//       $name = ucfirst($name);   // changes the array
//   }
//   unset($name);
//
// After the loop, $name still points at the last element. unset() it, so a
// later assignment to $name doesn't quietly change the array.

$prices = [100, 250];

// TODO: make the loop actually double the prices in the array.
foreach ($prices as $price) {
    $price *= 2;
}

// ---- checks: no need to change anything below this line ----
assert_same([200, 500], $prices);
