<?php

declare(strict_types=1);

// match1
//
// match is an expression: it gives a value, compares strictly (===) and has
// no fall-through. An input that matches no arm throws an UnhandledMatchError;
// a `default` arm catches everything the other arms don't:
//
//   $label = match ($size) {
//       's' => 'small',
//       'm', 'l' => 'medium or large',
//       default => 'unknown',
//   };

function status_text(int $code): string
{
    return match ($code) {
        200 => 'OK',
        301, 302 => 'Redirect',
        404 => 'Not Found',
        // TODO: any other code gives 'Unknown'.
    };
}

// ---- checks: no need to change anything below this line ----
assert_same('OK', status_text(200));
assert_same('Redirect', status_text(302));
assert_same('Unknown', status_text(500));
