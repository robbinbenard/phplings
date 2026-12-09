<?php

declare(strict_types=1);

// classes1
//
// Constructor promotion: a constructor parameter with a visibility keyword
// becomes a property automatically.

final class Point
{
    public function __construct(public int $x, public int $y)
    {
    }
}

// ---- checks: no need to change anything below this line ----
$point = new Point(1, 2);
assert_same(1, $point->x);
assert_same(2, $point->y);
