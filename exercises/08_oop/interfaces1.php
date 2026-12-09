<?php

declare(strict_types=1);

// interfaces1
//
// An interface describes what a class can do. Code that asks for the
// interface accepts every class that implements it.

interface Shape
{
    public function area(): float;
}

final class Rectangle implements Shape
{
    public function __construct(private float $width, private float $height)
    {
    }

    public function area(): float
    {
        return $this->width * $this->height;
    }
}

// TODO: Circle has an area() method, but it is not a Shape yet.
final class Circle
{
    public function __construct(private float $radius)
    {
    }

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }
}

function total_area(Shape ...$shapes): float
{
    return array_sum(array_map(fn (Shape $shape): float => $shape->area(), $shapes));
}

// ---- checks: no need to change anything below this line ----
assert_same(6.0 + M_PI, total_area(new Rectangle(2.0, 3.0), new Circle(1.0)));
