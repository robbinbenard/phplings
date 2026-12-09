<?php

declare(strict_types=1);

// inheritance1
//
// An abstract class is a half-finished class: it implements the shared
// behaviour and leaves the rest to its subclasses.

abstract class Animal
{
    public function __construct(protected string $name)
    {
    }

    abstract public function sound(): string;

    public function speak(): string
    {
        return "{$this->name} says {$this->sound()}";
    }
}

final class Dog extends Animal
{
    // TODO: a dog says "Woof".
}

// ---- checks: no need to change anything below this line ----
assert_same('Rex says Woof', (new Dog('Rex'))->speak());
