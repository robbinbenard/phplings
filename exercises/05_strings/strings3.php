<?php

declare(strict_types=1);

// strings3
//
// The standard library has a function for most string jobs. They return a
// new string and leave the original alone:
//
//   trim('  hi  ')                    'hi'       spaces at both ends removed
//   strtolower('PHP')                 'php'
//   str_replace('a', 'o', 'banana')   'bonono'   search, replace, subject

/** Turns "  Hello World " into "hello-world". */
function slugify(string $title): string
{
    // TODO: trim the whitespace, lowercase, and replace spaces with dashes.
    return $title;
}

// ---- checks: no need to change anything below this line ----
assert_same('hello-world', slugify('  Hello World '));
assert_same('php-is-fun', slugify('PHP is fun'));
