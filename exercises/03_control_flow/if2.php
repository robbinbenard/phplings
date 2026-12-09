<?php

declare(strict_types=1);

// if2
//
// FizzBuzz: a number divisible by 3 gives "Fizz", by 5 gives "Buzz", by both
// gives "FizzBuzz", and any other number gives itself. `$n % 3 === 0` means
// "$n divides by 3 with nothing left over".
//
// The first condition that is true wins, so the order of your conditions
// matters.

// TODO: fizzbuzz(15) should give "FizzBuzz".
function fizzbuzz(int $n): string
{
    if ($n % 3 === 0) {
        return 'Fizz';
    }
    if ($n % 5 === 0) {
        return 'Buzz';
    }
    if ($n % 15 === 0) {
        return 'FizzBuzz';
    }

    return (string) $n;
}

// ---- checks: no need to change anything below this line ----
assert_same('1', fizzbuzz(1));
assert_same('Fizz', fizzbuzz(9));
assert_same('Buzz', fizzbuzz(10));
assert_same('FizzBuzz', fizzbuzz(15));
assert_same('FizzBuzz', fizzbuzz(30));
