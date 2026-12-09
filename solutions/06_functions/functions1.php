<?php

declare(strict_types=1);

// functions1
//
// Parameters can have default values, and arguments can be passed by name,
// in any order.

function greet(string $name, string $greeting = 'Hello'): string
{
    return "$greeting, $name!";
}

// ---- checks: no need to change anything below this line ----
assert_same('Hello, Ada!', greet('Ada'));
assert_same('Hi, Bob!', greet(greeting: 'Hi', name: 'Bob'));
