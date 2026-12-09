<?php

declare(strict_types=1);

// classes2
//
// Private properties can only be touched from inside the class. Inside a
// method, reach the object's own properties through `$this`:
//
//   $this->count += 1;
//
// A bare `$count` would just be a local variable of that method.

final class BankAccount
{
    private int $balance = 0;

    public function deposit(int $amount): void
    {
        // TODO: change the property, not a local variable.
        $balance += $amount;
    }

    public function balance(): int
    {
        return $this->balance;
    }
}

// ---- checks: no need to change anything below this line ----
$account = new BankAccount();
$account->deposit(50);
$account->deposit(25);
assert_same(75, $account->balance());
