<?php

declare(strict_types=1);

// classes5
//
// A class can hold constants: `const NAME = value;` in the class body. Read
// them with `self::NAME` inside the class and `ClassName::NAME` outside.
//
// A class with a __toString() method can be used wherever a string is
// expected: concatenation, interpolation, echo or a (string) cast. PHP then
// also treats it as an instance of the built-in Stringable interface.

final class Euro
{
    public const SYMBOL = '€';

    public function __construct(private int $cents)
    {
    }

    public function __toString(): string
    {
        return self::SYMBOL . sprintf('%.2f', $this->cents / 100);
    }
}

// ---- checks: no need to change anything below this line ----
assert_same('€', Euro::SYMBOL);
assert_same('€2.50', (string) new Euro(250));
assert_same('Total: €10.05', 'Total: ' . new Euro(1005));
assert_true(new Euro(1) instanceof Stringable);
