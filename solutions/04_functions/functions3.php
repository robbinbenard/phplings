<?php

declare(strict_types=1);

// functions3
//
// Arguments are passed by value: the function gets its own copy, even of an
// array, and changes to that copy are lost when it returns. Put a `&` in
// front of a parameter to pass it by reference instead, so the function works
// on the caller's own variable:
//
//   function reset_counter(int &$counter): void { $counter = 0; }
//
// Returning a new value is usually clearer, but you will meet references in
// built-in functions such as sort(), which sorts the array you hand it.

/** @param list<string> $tags */
function add_tag(array &$tags, string $tag): void
{
    $tags[] = $tag;
}

// ---- checks: no need to change anything below this line ----
$tags = ['php'];
add_tag($tags, 'rust');
add_tag($tags, 'go');
assert_same(['php', 'rust', 'go'], $tags);
