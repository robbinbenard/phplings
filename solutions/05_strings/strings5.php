<?php

declare(strict_types=1);

// strings5
//
// A classic PHP trap: strpos() returns the position of the match, and the
// position of a match at the very start is 0. That is not a bool.

function is_secure(string $url): bool
{
    return str_starts_with($url, 'https://');
}

// ---- checks: no need to change anything below this line ----
assert_same(true, is_secure('https://example.com'));
assert_same(false, is_secure('http://example.com'));
assert_same(false, is_secure('ftp://example.com/?next=https://example.com'));
