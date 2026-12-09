<?php

declare(strict_types=1);

namespace Phplings;

use RuntimeException;

/** The ordered list of exercises, read from info.json. */
final class Exercises
{
    /** @var list<Exercise> */
    private array $all = [];

    public function __construct(string $root)
    {
        $file = $root . '/info.json';
        $json = @file_get_contents($file);
        if ($json === false) {
            throw new RuntimeException("Cannot read $file");
        }

        $info = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        foreach ($info['exercises'] as $entry) {
            $this->all[] = new Exercise(
                $entry['name'],
                $entry['dir'],
                $entry['hint'],
                $entry['starts_passing'] ?? false,
                $root,
            );
        }
    }

    /** @return list<Exercise> */
    public function all(): array
    {
        return $this->all;
    }

    /** Accepts a name ("variables1") or a path ("exercises/01_variables/variables1.php"). */
    public function find(string $nameOrPath): ?Exercise
    {
        $name = basename($nameOrPath, '.php');
        foreach ($this->all as $exercise) {
            if ($exercise->name === $name) {
                return $exercise;
            }
        }

        return null;
    }

    /** The first exercise after $after (wrapping around) that is not done yet. */
    public function nextPending(State $state, ?Exercise $after = null): ?Exercise
    {
        $count = count($this->all);
        $start = $after === null ? 0 : array_search($after, $this->all, true) + 1;

        for ($i = 0; $i < $count; $i++) {
            $exercise = $this->all[($start + $i) % $count];
            if (!$state->isDone($exercise->name)) {
                return $exercise;
            }
        }

        return null;
    }

    public function current(State $state): ?Exercise
    {
        $current = $state->current() === null ? null : $this->find($state->current());
        if ($current !== null && !$state->isDone($current->name)) {
            return $current;
        }

        return $this->nextPending($state);
    }

    public function doneCount(State $state): int
    {
        return count(array_filter($this->all, static fn (Exercise $e): bool => $state->isDone($e->name)));
    }
}
