<?php

declare(strict_types=1);

// loops1
//
// Two shorthands come in handy in loops: `$x += 5` is short for
// `$x = $x + 5` (and `-=`, `*=` work the same way), and `$x++` adds one.
//
// A while loop repeats its body as long as its condition is true:
//
//   $n = 1;
//   while ($n < 100) {
//       $n *= 2;
//   }
//   // $n is now 128
//
// Make sure the body moves the condition towards false, or the loop never
// ends (phplings stops it after 10 seconds).

/**
 * How many years until a savings balance has doubled, when interest is added
 * once a year? The interest is rounded down to whole cents.
 */
function years_to_double(int $cents, int $percent): int
{
    $balance = $cents;
    $years = 0;

    while ($balance < $cents * 2) {
        $balance += intdiv($balance * $percent, 100);
        $years++;
    }

    return $years;
}

// ---- checks: no need to change anything below this line ----
assert_same(8, years_to_double(10000, 10));
assert_same(15, years_to_double(10000, 5));
assert_same(1, years_to_double(10000, 100));
