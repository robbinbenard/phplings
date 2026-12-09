<?php

declare(strict_types=1);

// nullsafe1
//
// The nullsafe operator `?->` saves you a pile of `if ($x !== null)` checks.
// When the left side is null it stops, and the whole chain gives null:
//
//   $order?->customer?->name   // null if $order or its customer is null

final class Address
{
    public function __construct(public readonly string $city)
    {
    }
}

final class Customer
{
    public function __construct(public readonly ?Address $address = null)
    {
    }
}

function city_of(?Customer $customer): ?string
{
    // TODO: give null when there is no customer or no address.
    return $customer->address->city;
}

// ---- checks: no need to change anything below this line ----
assert_same('Utrecht', city_of(new Customer(new Address('Utrecht'))));
assert_same(null, city_of(new Customer()));
assert_same(null, city_of(null));
