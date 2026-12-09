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
        return match ($this) {
            self::Hearts, self::Diamonds => 'red',
            self::Clubs, self::Spades => 'black',
        };
    }
}

$unknown = Suit::tryFrom('X');

// ---- checks: no need to change anything below this line ----
assert_same('red', Suit::Diamonds->color());
assert_same('black', Suit::Spades->color());
assert_same('black', Suit::Clubs->color());
assert_same(null, $unknown);
