<?php

declare(strict_types=1);

// classes3
//
// Static properties and methods belong to the class itself, not to an
// instance of it. A static method has no `$this`; reach static properties
// through `self::` instead:
//
//   self::$count++;

final class IdGenerator
{
    private static int $last = 0;

    public static function next(): int
    {
        // TODO: there is no $this in a static method.
        return ++$this->last;
    }
}

// ---- checks: no need to change anything below this line ----
assert_same(1, IdGenerator::next());
assert_same(2, IdGenerator::next());
