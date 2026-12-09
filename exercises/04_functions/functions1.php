<?php

declare(strict_types=1);

// functions1
//
// A parameter can have a default value, used when the caller leaves that
// argument out:
//
//   function tax(int $cents, int $percent = 21): int { ... }
//
//   tax(1000);      // $percent is 21
//   tax(1000, 9);   // $percent is 9
//
// Arguments can also be passed by name, in any order:
// tax(percent: 9, cents: 1000).

// TODO: give $greeting the default value 'Hello'.
function greet(string $name, string $greeting): string
{
    return "$greeting, $name!";
}

// ---- checks: no need to change anything below this line ----
assert_same('Hello, Ada!', greet('Ada'));
assert_same('Hi, Bob!', greet(greeting: 'Hi', name: 'Bob'));
