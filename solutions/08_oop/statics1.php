<?php

declare(strict_types=1);

// statics1
//
// Late static binding: inside a parent class, `static` refers to the class
// that was actually called, `self` to the class the code lives in.

class Model
{
    public static function create(): static
    {
        return new static();
    }
}

final class User extends Model
{
}

// ---- checks: no need to change anything below this line ----
assert_true(User::create() instanceof User);
assert_same(Model::class, Model::create()::class);
