<?php

declare(strict_types=1);

// strings5
//
// A classic PHP trap: strpos() gives the position of a match, or false when
// there is none. A match at the very start is at position 0, and 0 is not
// true.
//
// PHP 8 added functions that answer the question directly with a bool:
//
//   str_starts_with('hello', 'he')   true
//   str_ends_with('hello', 'lo')     true
//   str_contains('hello', 'ell')     true

function is_secure(string $url): bool
{
    // TODO: true only when $url starts with "https://".
    return strpos($url, 'https://');
}

// ---- checks: no need to change anything below this line ----
assert_same(true, is_secure('https://example.com'));
assert_same(false, is_secure('http://example.com'));
assert_same(false, is_secure('ftp://example.com/?next=https://example.com'));
