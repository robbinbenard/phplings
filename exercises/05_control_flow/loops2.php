<?php

declare(strict_types=1);

// loops2
//
// foreach hands you a copy of each element. Changing that copy does not
// change the array.

$prices = [100, 250];

// TODO: make the loop actually double the prices in the array.
foreach ($prices as $price) {
    $price *= 2;
}

// ---- checks: no need to change anything below this line ----
assert_same([200, 500], $prices);
