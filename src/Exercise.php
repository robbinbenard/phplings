<?php

declare(strict_types=1);

namespace Phplings;

final class Exercise
{
    public function __construct(
        public readonly string $name,
        public readonly string $dir,
        public readonly string $hint,
        public readonly bool $startsPassing,
        private readonly string $root,
    ) {
    }

    public function relativePath(): string
    {
        return "exercises/{$this->dir}/{$this->name}.php";
    }

    public function relativeSolutionPath(): string
    {
        return "solutions/{$this->dir}/{$this->name}.php";
    }

    public function path(): string
    {
        return $this->root . '/' . $this->relativePath();
    }

    public function solutionPath(): string
    {
        return $this->root . '/' . $this->relativeSolutionPath();
    }

    /** The untouched copy that `phplings reset` restores. */
    public function originalPath(): string
    {
        return "{$this->root}/resources/originals/{$this->dir}/{$this->name}.php";
    }
}
