<?php

declare(strict_types=1);

// arrays3
//
// isset($array['key']) is the quick way to check for a key, but it also
// gives false when the key is there with the value null. array_key_exists()
// only asks whether the key is there. unset() removes a key.

/**
 * Whether the user made a choice for this setting, even if that choice was
 * null ("no avatar, thanks").
 *
 * @param array<string, mixed> $profile
 */
function has_setting(array $profile, string $key): bool
{
    // TODO: a key whose value is null counts too.
    return isset($profile[$key]);
}

$profile = ['name' => 'Ada', 'theme' => 'dark', 'avatar' => null];

// TODO: remove the theme from the profile.

// ---- checks: no need to change anything below this line ----
assert_same(true, has_setting($profile, 'name'));
assert_same(true, has_setting($profile, 'avatar'));
assert_same(false, has_setting($profile, 'theme'));
assert_same(false, has_setting($profile, 'language'));
assert_same(['name' => 'Ada', 'avatar' => null], $profile);
