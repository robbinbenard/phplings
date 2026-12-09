<?php

declare(strict_types=1);

// datetime1
//
// Prefer DateTimeImmutable over DateTime. Its methods never change the
// object you call them on, they return a new one. Which means you have to
// use what they return.

function due_date(DateTimeImmutable $start, int $days): DateTimeImmutable
{
    $start->modify("+$days days");

    return $start;
}

// ---- checks: no need to change anything below this line ----
$start = new DateTimeImmutable('2024-02-27');
assert_same('2024-03-01', due_date($start, 3)->format('Y-m-d'));
assert_same('2024-02-27', $start->format('Y-m-d'));
