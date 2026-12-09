<?php

declare(strict_types=1);

// types2
//
// Every exercise starts with `declare(strict_types=1);`. With that line PHP
// no longer converts scalar arguments for you: passing a string where an int
// is declared is a TypeError.

function double(int $number): int
{
    return $number * 2;
}

$input = '21'; // imagine this came from a form or a query string

// TODO: make this call valid without touching double().
$result = double($input);

// ---- checks: no need to change anything below this line ----
assert_same('21', $input);
assert_same(42, $result);
