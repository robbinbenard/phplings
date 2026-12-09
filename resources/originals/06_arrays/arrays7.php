<?php

declare(strict_types=1);

// arrays7
//
// Two bits of syntax that make working with arrays pleasant. Destructuring
// takes an array apart into variables, and the spread operator `...` unpacks
// one array into another:
//
//   [$first, $second] = ['a', 'b'];   // $first is 'a', $second is 'b'
//   $more = [...$list, 4];            // every element of $list, then 4

$point = [3, 4];

// TODO: destructure $point into $x and $y.

$first = [1, 2];
$second = [3, 4];

// TODO: use the spread operator so that $all becomes [1, 2, 3, 4].
$all = [$first, $second];

// ---- checks: no need to change anything below this line ----
assert_same(3, $x);
assert_same(4, $y);
assert_same([1, 2, 3, 4], $all);
