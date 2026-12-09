<?php

declare(strict_types=1);

namespace Phplings;

final class Result
{
    public function __construct(
        public readonly bool $passed,
        public readonly string $output,
        public readonly bool $timedOut = false,
    ) {
    }
}
