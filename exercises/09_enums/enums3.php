<?php

declare(strict_types=1);

// enums3
//
// A backed enum has two ways to turn a raw value into a case. from() throws
// a ValueError for a value that has no case; tryFrom() gives null instead:
//
//   Size::from('xl')      // ValueError
//   Size::tryFrom('xl')   // null

enum Suit: string
{
    case Hearts = 'H';
    case Diamonds = 'D';
    case Clubs = 'C';
    case Spades = 'S';
}

/** Reads a suit typed in by a user, who may well type nonsense. */
function parse_suit(string $input): ?Suit
{
    // TODO: give null for input that is not a suit, instead of throwing.
    return Suit::from($input);
}

// ---- checks: no need to change anything below this line ----
assert_same(Suit::Hearts, parse_suit('H'));
assert_same(null, parse_suit('X'));
