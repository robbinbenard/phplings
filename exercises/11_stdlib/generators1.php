<?php

declare(strict_types=1);

// generators1
//
// A generator produces its values one at a time, on demand, instead of
// building a whole array in memory first. Any function that contains `yield`
// is a generator:
//
//   function evens(): Generator
//   {
//       for ($i = 2; $i <= 6; $i += 2) {
//           yield $i;   // hands out 2, then 4, then 6
//       }
//   }

/** @return iterable<int> */
function countdown(int $from): iterable
{
    // TODO: yield $from, $from - 1, ... down to 1.
    return [];
}

// ---- checks: no need to change anything below this line ----
assert_true(countdown(3) instanceof Generator);
assert_same([3, 2, 1], iterator_to_array(countdown(3), false));
