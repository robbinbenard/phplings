# phplings

Small exercises to get you used to reading and writing PHP, in the spirit of
[rustlings](https://github.com/rust-lang/rustlings). Every exercise is a PHP
file with something broken or missing. You fix it, phplings checks it.

## Requirements

PHP 8.2 or newer on macOS or Linux (WSL works too). No Composer, no dependencies.

## Getting started

```sh
./phplings
```

This starts watch mode. It shows the current exercise and runs it again every
time you save the file. Open the file it names in your editor and fix it.

| Key | Action                                             |
|-----|----------------------------------------------------|
| `n` | go to the next exercise (once the current passes)  |
| `h` | show or hide the hint                              |
| `l` | list all exercises                                 |
| `r` | run the exercise again                             |
| `q` | quit                                               |

Your progress is kept in `.phplings-state.json`.

## Other commands

```sh
./phplings run [name]     # run one exercise once (default: the current one)
./phplings hint [name]    # show the hint
./phplings list           # all exercises and your progress
./phplings check          # run everything and record which exercises pass
./phplings reset <name>   # restore one exercise to its original state
./phplings reset --all    # restore everything and start over
```

## How an exercise is checked

The file is run with PHP. It passes when it finishes without any error,
warning, notice, deprecation or failed check. The checks at the bottom of each
file use three helpers from `src/prelude.php`:

```php
assert_same($expected, $actual);                    // strict (===) comparison
assert_true($condition);
assert_throws(SomeException::class, fn () => ...);
```

Stuck? Press `h` for a hint. A worked solution for every exercise is in
`solutions/`, but try without it first.

## Topics

| Directory         | Subject                                                  |
|-------------------|----------------------------------------------------------|
| `00_intro`        | how phplings works, syntax errors                        |
| `01_variables`    | variables, constants, references, `??`                   |
| `02_types`        | `===`, strict types, nullable types, int and float       |
| `03_strings`      | quotes, string functions, `sprintf`                      |
| `04_arrays`       | lists, maps, map/filter, destructuring, sorting          |
| `05_control_flow` | `match`, loops                                           |
| `06_functions`    | defaults, named arguments, variadics, closures           |
| `07_classes`      | constructor promotion, visibility, static, readonly      |
| `08_oop`          | interfaces, abstract classes, traits, late static binding|
| `09_enums`        | backed enums, enum methods                               |
| `10_errors`       | try/catch, custom exceptions, `finally`                  |
| `11_modern_php`   | nullsafe, generators, JSON, `DateTimeImmutable`          |
| `12_namespaces`   | namespaces and `use`                                     |
| `13_quiz`         | everything together                                      |

## Adding an exercise

1. Put the broken file in `exercises/<dir>/<name>.php` and an identical copy in
   `resources/originals/<dir>/<name>.php` (that copy is what `reset` restores).
2. Put the fixed version in `solutions/<dir>/<name>.php`.
3. Add an entry with `name`, `dir` and `hint` to `info.json`. The order in that
   file is the order of the exercises.
4. Run `./phplings dev-check`. It verifies that every solution passes and that
   every untouched exercise fails.
