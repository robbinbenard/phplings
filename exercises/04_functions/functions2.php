<?php

declare(strict_types=1);

// functions2
//
// A variadic parameter, written with `...`, accepts any number of arguments
// and collects them into an array:
//
//   function shout(string ...$words): string { ... }
//
//   shout('hi', 'there');   // $words is ['hi', 'there']
//   shout();                // $words is []

// TODO: make sum() accept any number of ints.
function sum(int $numbers): int
{
    return array_sum($numbers);
}

// ---- checks: no need to change anything below this line ----
assert_same(6, sum(1, 2, 3));
assert_same(0, sum());
