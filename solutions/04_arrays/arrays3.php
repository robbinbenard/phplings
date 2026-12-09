<?php

declare(strict_types=1);

// arrays3
//
// array_filter() and array_map() replace many hand-written loops. Arrow
// functions (`fn ($x) => ...`) keep the callbacks short.

/**
 * Returns the squares of the even numbers.
 *
 * @param list<int> $numbers
 * @return list<int>
 */
function even_squares(array $numbers): array
{
    $even = array_values(array_filter($numbers, fn (int $n): bool => $n % 2 === 0));

    return array_map(fn (int $n): int => $n * $n, $even);
}

// ---- checks: no need to change anything below this line ----
assert_same([4, 16], even_squares([1, 2, 3, 4]));
assert_same([], even_squares([1, 3]));
