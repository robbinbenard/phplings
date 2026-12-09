<?php

declare(strict_types=1);

// enums2
//
// Enums can have methods. Inside one, `$this` is the current case, which
// pairs nicely with match:
//
//   public function label(): string
//   {
//       return match ($this) {
//           self::Small => 'S',
//           self::Medium, self::Large => 'M or L',
//       };
//   }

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

// ---- checks: no need to change anything below this line ----
assert_same('red', Suit::Hearts->color());
assert_same('red', Suit::Diamonds->color());
assert_same('black', Suit::Spades->color());
assert_same('black', Suit::Clubs->color());
