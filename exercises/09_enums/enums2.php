<?php

declare(strict_types=1);

// enums2
//
// Enums can have methods. And there are two ways to go from a raw value to
// a case: from() and tryFrom().

enum Suit: string
{
    case Hearts = 'H';
    case Diamonds = 'D';
    case Clubs = 'C';
    case Spades = 'S';

    public function color(): string
    {
        // TODO: hearts and diamonds are red, clubs and spades are black.
        return 'red';
    }
}

// TODO: 'X' is not a valid suit. Make this give null instead of throwing.
$unknown = Suit::from('X');

// ---- checks: no need to change anything below this line ----
assert_same('red', Suit::Diamonds->color());
assert_same('black', Suit::Spades->color());
assert_same('black', Suit::Clubs->color());
assert_same(null, $unknown);
