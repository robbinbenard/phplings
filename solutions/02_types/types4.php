<?php

declare(strict_types=1);

// types4
//
// The `/` operator returns an int when the division is exact and a float
// otherwise. A float is not an int, so the return type below is violated as
// soon as the numbers don't divide evenly.

/** How many pages do we need to show all items? */
function page_count(int $items, int $perPage): int
{
    return (int) ceil($items / $perPage);
}

// ---- checks: no need to change anything below this line ----
assert_same(2, page_count(10, 5));
assert_same(4, page_count(10, 3));
assert_same(1, page_count(1, 20));
