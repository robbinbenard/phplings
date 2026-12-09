<?php

declare(strict_types=1);

// strings4
//
// sprintf() fills the placeholders in a format with the arguments after it.
// It is the easiest way to control how numbers are shown:
//
//   sprintf('%s is %d', 'Ada', 36)   'Ada is 36'   %s string, %d integer
//   sprintf('%.2f', 2.5)             '2.50'        float with 2 decimals
//   sprintf('%d%%', 50)              '50%'         %% is a literal %

function price_label(string $product, float $price): string
{
    // TODO: fix the format so the result looks like "Coffee: EUR 2.50".
    return sprintf('%s %s', $product, $price);
}

// ---- checks: no need to change anything below this line ----
assert_same('Coffee: EUR 2.50', price_label('Coffee', 2.5));
assert_same('Tea: EUR 2.00', price_label('Tea', 2));
