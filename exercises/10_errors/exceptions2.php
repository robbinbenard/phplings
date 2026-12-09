<?php

declare(strict_types=1);

// exceptions2
//
// Your own exception classes let callers catch exactly the failure they can
// handle, and nothing else. They usually extend one of PHP's own exception
// classes and need no body at all:
//
//   final class NotFound extends RuntimeException
//   {
//   }

// TODO: define the exception InsufficientFunds, a kind of RuntimeException.

function withdraw(int $balance, int $amount): int
{
    if ($amount > $balance) {
        throw new InsufficientFunds("Cannot withdraw $amount from a balance of $balance");
    }

    return $balance - $amount;
}

// ---- checks: no need to change anything below this line ----
assert_same(30, withdraw(100, 70));
assert_throws(InsufficientFunds::class, fn () => withdraw(10, 20));
assert_true(is_subclass_of(InsufficientFunds::class, RuntimeException::class));
