<?php

declare(strict_types=1);

// strings3
//
// The standard library has a function for most string jobs. Strings are
// values: these functions return a new string and leave the original alone.

/** Turns "  Hello World " into "hello-world". */
function slugify(string $title): string
{
    return str_replace(' ', '-', strtolower(trim($title)));
}

// ---- checks: no need to change anything below this line ----
assert_same('hello-world', slugify('  Hello World '));
assert_same('php-is-fun', slugify('PHP is fun'));
