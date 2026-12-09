<?php

declare(strict_types=1);

// arrays4
//
// explode() splits a string into an array, implode() joins an array into a
// string, and in_array() checks whether a value is in an array:
//
//   explode(' ', 'a b c')             ['a', 'b', 'c']
//   implode('-', ['a', 'b'])          'a-b'
//   in_array('b', ['a', 'b'], true)   true
//
// Give in_array() `true` as its third argument, so that it compares with ===
// instead of ==.

/**
 * "php,rust,go" becomes ['php', 'rust', 'go'].
 *
 * @return list<string>
 */
function parse_tags(string $input): array
{
    return explode(',', $input);
}

/**
 * ['php', 'rust'] becomes "php, rust".
 *
 * @param list<string> $tags
 */
function format_tags(array $tags): string
{
    return implode(', ', $tags);
}

/** @param list<string> $tags */
function has_tag(array $tags, string $tag): bool
{
    return in_array($tag, $tags, true);
}

// ---- checks: no need to change anything below this line ----
$tags = parse_tags('php,rust,go');
assert_same(['php', 'rust', 'go'], $tags);
assert_same('php, rust, go', format_tags($tags));
assert_same(true, has_tag($tags, 'rust'));
assert_same(false, has_tag($tags, 'java'));
