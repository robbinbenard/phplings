<?php

declare(strict_types=1);

// inheritance2
//
// A subclass overrides a method of its parent by defining one with the same
// name. Inside it, `parent::method()` still calls the parent's version, so
// you can extend the behaviour instead of replacing it. The constructor
// works the same way: a subclass with its own constructor has to call
// parent::__construct() itself.
//
// `protected` members are visible in the class and its subclasses, but not
// from outside.

class Employee
{
    public function __construct(protected string $name, protected int $salary)
    {
    }

    public function describe(): string
    {
        return "{$this->name} earns {$this->salary}";
    }
}

final class Manager extends Employee
{
    public function __construct(string $name, int $salary, private int $reports)
    {
        // TODO: let Employee set the name and salary.
    }

    public function describe(): string
    {
        // TODO: reuse the description of Employee and add ", manages N people".
        return '';
    }
}

// ---- checks: no need to change anything below this line ----
assert_same('Bob earns 3000', (new Employee('Bob', 3000))->describe());
assert_same('Ada earns 5000, manages 3 people', (new Manager('Ada', 5000, 3))->describe());
