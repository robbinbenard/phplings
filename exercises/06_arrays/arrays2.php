<?php

declare(strict_types=1);

// arrays2
//
// Arrays can also map keys to values. foreach walks over them in the order
// they were added, and can hand you each key as well as its value:
//
//   foreach ($ages as $name => $age) {
//       echo "$name is $age";
//   }

$stock = ['coffee' => 12, 'tea' => 7];

$lines = [];
// TODO: take the key as well, so that $product exists.
foreach ($stock as $amount) {
    $lines[] = "$product: $amount";
}

// ---- checks: no need to change anything below this line ----
assert_same(['coffee: 12', 'tea: 7'], $lines);
