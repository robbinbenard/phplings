<?php

declare(strict_types=1);

// json1
//
// json_decode() has two defaults that surprise people: JSON objects become
// stdClass objects rather than arrays, and invalid JSON quietly gives null.
// You can switch both off:
//
//   json_decode($json, true)
//       gives arrays instead of objects
//   json_decode($json, flags: JSON_THROW_ON_ERROR)
//       throws a JsonException for invalid JSON

/** @return array<string, mixed> */
function decode(string $json): array
{
    return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
}

// ---- checks: no need to change anything below this line ----
assert_same(['name' => 'Ada', 'tags' => ['math']], decode('{"name": "Ada", "tags": ["math"]}'));
assert_throws(JsonException::class, fn () => decode('{oops'));
