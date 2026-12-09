<?php

declare(strict_types=1);

// arrays2
//
// Arrays can also map keys to values. foreach walks over them in insertion
// order.

$stock = ['coffee' => 12, 'tea' => 7];

$lines = [];
foreach ($stock as $product => $amount) {
    $lines[] = "$product: $amount";
}

// ---- checks: no need to change anything below this line ----
assert_same(['coffee: 12', 'tea: 7'], $lines);
