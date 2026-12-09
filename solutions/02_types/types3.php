<?php

declare(strict_types=1);

// types3
//
// A return type is a promise. This function promises a string, but for an
// unknown id it wants to return null.
//
// A `?` in front of a type allows null as well: `?int` means "an int or null".

function find_username(int $id): ?string
{
    $users = [1 => 'ada', 2 => 'grace'];

    return $users[$id] ?? null;
}

// ---- checks: no need to change anything below this line ----
assert_same('ada', find_username(1));
assert_same(null, find_username(99));
