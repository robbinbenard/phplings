<?php

declare(strict_types=1);

// quiz1
//
// Time to combine what you have learned so far. Write receipt(), which turns
// the lines of an order into a receipt like this:
//
//   coffee: 2 x 2.50 = 5.00
//   tea: 1 x 2.00 = 2.00
//   total: 7.00
//
//  - one line per product, sorted by product name
//  - leave out products with a quantity of 0
//  - finish with the total line
//  - every line ends with "\n", the last one too
//
// Prices are in cents. sprintf('%.2f', $cents / 100) shows them as euros.

/**
 * @param array<string, array{int, int}> $lines product => [price in cents, quantity]
 */
function receipt(array $lines): string
{
    ksort($lines);

    $receipt = '';
    $total = 0;
    foreach ($lines as $product => [$cents, $quantity]) {
        if ($quantity === 0) {
            continue;
        }
        $subtotal = $cents * $quantity;
        $total += $subtotal;
        $receipt .= sprintf("%s: %d x %.2f = %.2f\n", $product, $quantity, $cents / 100, $subtotal / 100);
    }

    return $receipt . sprintf("total: %.2f\n", $total / 100);
}

// ---- checks: no need to change anything below this line ----
assert_same(
    "coffee: 2 x 2.50 = 5.00\ntea: 1 x 2.00 = 2.00\ntotal: 7.00\n",
    receipt(['tea' => [200, 1], 'coffee' => [250, 2]]),
);
assert_same(
    "cake: 1 x 3.95 = 3.95\ntotal: 3.95\n",
    receipt(['water' => [100, 0], 'cake' => [395, 1]]),
);
assert_same("total: 0.00\n", receipt([]));
