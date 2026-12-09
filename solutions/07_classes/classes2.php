<?php

declare(strict_types=1);

// classes2
//
// Private properties can only be touched from inside the class.

final class BankAccount
{
    private int $balance = 0;

    public function deposit(int $amount): void
    {
        $this->balance += $amount;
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
