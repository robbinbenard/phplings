<?php

declare(strict_types=1);

// loops2
//
// foreach walks over every element of an array. Inside any loop, `continue`
// skips the rest of the body and moves on to the next element, and `break`
// leaves the loop completely.

/**
 * Adds up the readings of a sensor. Negative readings are glitches: skip
 * them. A reading of exactly 0 means the sensor was switched off: stop there
 * and ignore everything after it.
 *
 * @param list<int> $readings
 */
function total_reading(array $readings): int
{
    $total = 0;
    foreach ($readings as $reading) {
        if ($reading < 0) {
            continue;
        }
        if ($reading === 0) {
            break;
        }
        $total += $reading;
    }

    return $total;
}

// ---- checks: no need to change anything below this line ----
assert_same(6, total_reading([1, 2, 3]));
assert_same(6, total_reading([1, -5, 2, 3]));
assert_same(3, total_reading([1, 2, 0, 100]));
assert_same(0, total_reading([0, 5]));
