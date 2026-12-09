<?php

declare(strict_types=1);

// strings2
//
// The `.` operator glues strings together, and `.=` appends to a string
// variable:
//
//   $greeting = 'Hello' . ', ' . $name;
//   $greeting .= '!';
//
// `+` is for numbers only: on two strings that are not numbers it throws a
// TypeError.

function full_name(string $first, string $last): string
{
    return $first + ' ' + $last;
}

/** @param list<string> $items */
function bullet_list(array $items): string
{
    $list = '';
    foreach ($items as $item) {
        // TODO: add a line to the list instead of replacing it.
        $list = '- ' . $item . "\n";
    }

    return $list;
}

// ---- checks: no need to change anything below this line ----
assert_same('Ada Lovelace', full_name('Ada', 'Lovelace'));
assert_same("- tea\n- coffee\n", bullet_list(['tea', 'coffee']));
