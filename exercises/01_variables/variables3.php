<?php

declare(strict_types=1);

// variables3
//
// Dividing whole numbers has a catch. The / operator gives a float whenever
// the result is not whole: 7 / 2 is 3.5. Even 6 / 2 gives the float 3.0
// rather than the int 3, which matters because 3.0 === 3 is false.
//
// Two operators stay with whole numbers:
//
//   intdiv(7, 2)   is 3   how many times 2 fits in 7, as an int
//   7 % 2          is 1   what is left over after that

/**
 * Packs apples into bags of $perBag.
 *
 * @return array{int, int} the number of full bags, and the apples left over
 */
function pack_apples(int $apples, int $perBag): array
{
    // TODO: only full bags count, and they should be a whole number.
    $bags = $apples / $perBag;
    // TODO: the apples that do not fill a whole bag.
    $leftover = 0;

    return [$bags, $leftover];
}

// ---- checks: no need to change anything below this line ----
assert_same([3, 2], pack_apples(17, 5));
assert_same([2, 0], pack_apples(10, 5));
assert_same([0, 4], pack_apples(4, 6));
