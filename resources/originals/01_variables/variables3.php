<?php

declare(strict_types=1);

// variables3
//
// Besides + - and *, PHP has % (the remainder of a division) and ** (power).
// The / operator gives a float whenever the division is not exact, so 7 / 2
// is 3.5. intdiv() divides and keeps only the whole part, as an int.
//
// Compound assignment saves some typing: `$x += 5` is short for
// `$x = $x + 5`, and `$x++` adds one. You will use those in the loops later.

/**
 * Splits a number of seconds into whole hours, minutes and seconds.
 *
 * @return array{int, int, int}
 */
function split_duration(int $seconds): array
{
    // TODO: calculate the whole hours, then the whole minutes that are left
    //       over, then the seconds that are left over.
    $hours = 0;
    $minutes = 0;
    $rest = 0;

    return [$hours, $minutes, $rest];
}

// ---- checks: no need to change anything below this line ----
assert_same([1, 2, 5], split_duration(3725));
assert_same([0, 1, 30], split_duration(90));
assert_same([2, 0, 0], split_duration(7200));
