<?php

declare(strict_types=1);

// arrays5
//
// array_filter() keeps the elements for which a function returns true:
//
//   array_filter([5, 12, 30], fn (int $n): bool => $n > 10)
//   // [1 => 12, 2 => 30]
//
// Look at the keys: array_filter() keeps the original ones, so the result
// is no longer a list. array_values() numbers the elements from 0 again:
//
//   array_values([1 => 12, 2 => 30])   // [12, 30]

/**
 * @param list<int> $numbers
 * @return list<int>
 */
function evens(array $numbers): array
{
    return array_values(array_filter($numbers, fn (int $n): bool => $n % 2 === 0));
}

// ---- checks: no need to change anything below this line ----
assert_same([2, 4], evens([1, 2, 3, 4]));
assert_same([8], evens([7, 8]));
assert_same([], evens([1, 3]));
