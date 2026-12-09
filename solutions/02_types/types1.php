<?php

declare(strict_types=1);

// types1
//
// PHP has two equality operators. `==` juggles types before comparing, `===`
// compares type and value. You almost always want `===`.

function is_zero(mixed $value): bool
{
    return $value === 0;
}

// ---- checks: no need to change anything below this line ----
assert_same(true, is_zero(0));
assert_same(false, is_zero(null));
assert_same(false, is_zero(false));
assert_same(false, is_zero('0'));
