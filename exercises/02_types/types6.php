<?php

declare(strict_types=1);

// types6
//
// Floats are stored in binary, and most decimal fractions, like 0.1 or 0.29,
// have no exact binary form. So 0.1 + 0.2 is 0.30000000000000004, and
// 0.29 * 100 is 28.999999999999996.
//
// Casting a float to int does not round, it cuts off everything after the
// point. round() rounds to the nearest whole number, but gives a float:
//
//   (int) 28.9999    28
//   round(28.9999)   29.0
//
// That is why amounts of money are kept as whole cents in an int.

/** Converts an amount in euros, as typed in by a user, to cents. */
function to_cents(float $euros): int
{
    // TODO: round before casting.
    return (int) ($euros * 100);
}

// ---- checks: no need to change anything below this line ----
assert_same(250, to_cents(2.5));
assert_same(29, to_cents(0.29));
assert_same(1999, to_cents(19.99));
assert_same(30, to_cents(0.1 + 0.2));
