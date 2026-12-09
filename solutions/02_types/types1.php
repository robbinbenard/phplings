<?php

declare(strict_types=1);

// types1
//
// PHP has two equality operators. `==` converts both sides to the same type
// before comparing, which leads to surprises; `===` compares type and value.
// You almost always want `===`.
//
//   0 == '0'    true        0 === '0'    false
//   0 == null   true        0 === null   false
//
// (The type `mixed` below means: any type at all.)

function is_zero(mixed $value): bool
{
    return $value === 0;
}

// ---- checks: no need to change anything below this line ----
assert_same(true, is_zero(0));
assert_same(false, is_zero(null));
assert_same(false, is_zero(false));
assert_same(false, is_zero('0'));
