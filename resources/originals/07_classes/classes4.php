<?php

declare(strict_types=1);

// classes4
//
// A readonly property cannot change after construction. That makes value
// objects safe to pass around: "changing" one means creating a new one.

final class Money
{
    public function __construct(public readonly int $cents)
    {
    }

    public function add(Money $other): Money
    {
        // TODO: return a new Money instead of changing this one.
        $this->cents += $other->cents;

        return $this;
    }
}

// ---- checks: no need to change anything below this line ----
$price = new Money(500);
$total = $price->add(new Money(250));
assert_same(750, $total->cents);
assert_same(500, $price->cents);
