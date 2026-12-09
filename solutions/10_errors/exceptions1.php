<?php

declare(strict_types=1);

// exceptions1
//
// An exception travels up the call stack until something catches it. Code
// that might throw goes in a try block, the handling in a catch block:
//
//   try {
//       $user = find_user($id);
//   } catch (NotFound $e) {
//       $user = null;
//   }

function parse_age(string $input): int
{
    if (!ctype_digit($input)) {
        throw new InvalidArgumentException("Not a valid age: $input");
    }

    return (int) $input;
}

function age_or_default(string $input, int $default): int
{
    try {
        return parse_age($input);
    } catch (InvalidArgumentException) {
        return $default;
    }
}

// ---- checks: no need to change anything below this line ----
assert_same(42, age_or_default('42', 18));
assert_same(18, age_or_default('forty-two', 18));
