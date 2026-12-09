<?php

declare(strict_types=1);

// match1
//
// match is an expression: it returns a value, compares strictly (===) and
// has no fall-through. It also insists that every input is handled.

function status_text(int $code): string
{
    return match ($code) {
        200 => 'OK',
        301, 302 => 'Redirect',
        404 => 'Not Found',
        default => 'Unknown',
    };
}

// ---- checks: no need to change anything below this line ----
assert_same('OK', status_text(200));
assert_same('Redirect', status_text(302));
assert_same('Unknown', status_text(500));
