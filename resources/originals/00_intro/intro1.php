<?php

declare(strict_types=1);

// intro1
//
// Welcome to phplings!
//
// Every exercise is a small PHP file with something broken or missing. Your
// job is to fix it. In watch mode, phplings runs the file again each time you
// save it.
//
// The checks at the bottom of each file use three small helpers:
//
//   assert_same($expected, $actual);                 // strict (===) comparison
//   assert_true($condition);
//   assert_throws(SomeException::class, fn () => ...);
//
// Warnings, notices and deprecations count as failures too, so an exercise
// only passes when it runs completely clean.
//
// This first exercise already passes. Have a look around, then press `n` to
// move on to the next one.

echo "Hello from phplings!\n";

// ---- checks: no need to change anything below this line ----
assert_same(2, 1 + 1);
