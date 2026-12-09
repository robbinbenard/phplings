<?php

declare(strict_types=1);

// strings3
//
// sprintf() builds a string from a format with placeholders. It is the
// easiest way to control how numbers are shown.

function price_label(string $product, float $price): string
{
    // TODO: fix the format so the result looks like "Coffee: EUR 2.50".
    return sprintf('%s %s', $product, $price);
}

// ---- checks: no need to change anything below this line ----
assert_same('Coffee: EUR 2.50', price_label('Coffee', 2.5));
assert_same('Tea: EUR 2.00', price_label('Tea', 2));
