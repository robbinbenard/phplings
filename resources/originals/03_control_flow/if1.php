<?php

declare(strict_types=1);

// if1
//
// if / elseif / else runs the first branch whose condition is true and skips
// the rest. Comparisons: < <= > >= === !==
//
//   if ($age >= 18) {
//       $ticket = 'adult';
//   } elseif ($age >= 12) {
//       $ticket = 'teen';
//   } else {
//       $ticket = 'child';
//   }

/**
 * Shipping costs, in cents:
 *  - orders of 50 euro or more ship for free
 *  - orders of 20 euro or more (but under 50) pay 2.95
 *  - smaller orders pay 4.95
 */
function shipping_cents(int $orderCents): int
{
    if ($orderCents > 5000) {
        return 0;
    }

    // TODO: check the boundaries against the rules above, and add the
    //       middle tier.
    return 495;
}

// ---- checks: no need to change anything below this line ----
assert_same(0, shipping_cents(7500));
assert_same(0, shipping_cents(5000));
assert_same(295, shipping_cents(4999));
assert_same(295, shipping_cents(2000));
assert_same(495, shipping_cents(1999));
