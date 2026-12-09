<?php

declare(strict_types=1);

// quiz1
//
// Time to combine what you have learned. Finish this small shopping cart:
//
//  - CartItem::subtotal() is the price times the quantity
//  - Cart::add() throws an InvalidArgumentException for a quantity below 1
//  - adding a product that is already in the cart increases its quantity
//  - Cart::total() is the sum of all subtotals, in cents
//  - Cart::names() lists the product names in alphabetical order

final class CartItem
{
    public function __construct(
        public readonly string $name,
        public readonly int $cents,
        public readonly int $quantity,
    ) {
    }

    public function subtotal(): int
    {
        return $this->cents * $this->quantity;
    }
}

final class Cart
{
    /** @var array<string, CartItem> */
    private array $items = [];

    public function add(string $name, int $cents, int $quantity = 1): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1');
        }

        $quantity += ($this->items[$name] ?? null)?->quantity ?? 0;
        $this->items[$name] = new CartItem($name, $cents, $quantity);
    }

    public function total(): int
    {
        return array_sum(array_map(fn (CartItem $item): int => $item->subtotal(), $this->items));
    }

    /** @return list<string> */
    public function names(): array
    {
        $names = array_keys($this->items);
        sort($names);

        return $names;
    }
}

// ---- checks: no need to change anything below this line ----
$cart = new Cart();
$cart->add('tea', 200);
$cart->add('coffee', 250, 2);
$cart->add('tea', 200, 2);

assert_same(600, (new CartItem('tea', 200, 3))->subtotal());
assert_same(1100, $cart->total());
assert_same(['coffee', 'tea'], $cart->names());
assert_throws(InvalidArgumentException::class, fn () => $cart->add('milk', 100, 0));
assert_same(1100, $cart->total());
