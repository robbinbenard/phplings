<?php

declare(strict_types=1);

// variables1
//
// Variables start with a `$` and come into existence when you assign to them.
// Reading one that was never assigned is a warning: "Undefined variable".

$total = 10;
$total = $total + 5;

// ---- checks: no need to change anything below this line ----
assert_same(15, $total);
