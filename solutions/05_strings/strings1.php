<?php

declare(strict_types=1);

// strings1
//
// PHP has two kinds of quotes. Single quotes are taken literally, double
// quotes interpolate variables: "Hi $name" or "Hi {$user->name}".

function greeting(string $name): string
{
    return "Hello, $name!";
}

// ---- checks: no need to change anything below this line ----
assert_same('Hello, Ada!', greeting('Ada'));
assert_same('Hello, Grace!', greeting('Grace'));
