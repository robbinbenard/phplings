<?php

declare(strict_types=1);

// classes1
//
// Constructor promotion: a constructor parameter with a visibility keyword in
// front of it becomes a property, assigned automatically:
//
//   final class User
//   {
//       public function __construct(public string $name)
//       {
//       }
//   }
//
//   (new User('Ada'))->name;   // 'Ada'

final class Point
{
    // TODO: turn $x and $y into public properties.
    public function __construct(int $x, int $y)
    {
    }
}

// ---- checks: no need to change anything below this line ----
$point = new Point(1, 2);
assert_same(1, $point->x);
assert_same(2, $point->y);
