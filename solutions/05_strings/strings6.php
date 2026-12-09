<?php

declare(strict_types=1);

// strings6
//
// strlen() and substr() count bytes, not characters. Text is nearly always
// UTF-8, where characters like é, ü and € take two or three bytes. Cutting
// by bytes can even split a character in half and leave broken text.
//
// The mb_ (multibyte) functions count characters instead: mb_strlen(),
// mb_substr(), mb_strtoupper() and friends.

/** Shortens text to at most $max characters, ending in "…" when it was cut. */
function shorten(string $text, int $max): string
{
    if (mb_strlen($text) <= $max) {
        return $text;
    }

    return mb_substr($text, 0, $max - 1) . '…';
}

// ---- checks: no need to change anything below this line ----
assert_same('Coffee', shorten('Coffee', 6));
assert_same('Café', shorten('Café', 4));
assert_same('Crème…', shorten('Crème brûlée', 6));
assert_same('Espre…', shorten('Espresso', 6));
