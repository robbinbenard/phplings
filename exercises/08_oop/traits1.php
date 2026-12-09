<?php

declare(strict_types=1);

// traits1
//
// A trait is a bundle of methods that you can mix into any class by writing
// `use TraitName;` inside the class body. The methods then work as if they
// were written in the class itself.

trait Greets
{
    public function greet(): string
    {
        return "Hi, I'm {$this->name}";
    }
}

final class Person
{
    // TODO: give Person the methods of Greets.

    public function __construct(private string $name)
    {
    }
}

// ---- checks: no need to change anything below this line ----
assert_same("Hi, I'm Ada", (new Person('Ada'))->greet());
