<?php

declare(strict_types=1);

// loops1
//
// The order of your conditions matters.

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

$output = [];
for ($i = 1; $i <= 15; $i++) {
    $output[] = fizzbuzz($i);
}

// ---- checks: no need to change anything below this line ----
assert_same('1 2 Fizz 4 Buzz', implode(' ', array_slice($output, 0, 5)));
assert_same('FizzBuzz', $output[14]);
