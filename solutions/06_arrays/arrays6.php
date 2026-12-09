<?php

declare(strict_types=1);

// arrays6
//
// array_map() calls a function on every element and collects the results:
//
//   array_map(fn (int $n): int => $n + 1, [1, 2, 3])   // [2, 3, 4]
//
// Mind the argument order: array_map() takes the function first and the
// array second, array_filter() the other way around.

/**
 * @param list<string> $names
 * @return list<string>
 */
function initials(array $names): array
{
    return array_map(fn (string $name): string => $name[0], $names);
}

// ---- checks: no need to change anything below this line ----
assert_same(['A', 'G'], initials(['Ada', 'Grace']));
assert_same([], initials([]));
