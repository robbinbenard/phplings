<?php

declare(strict_types=1);

namespace Phplings;

/** Terminal output: colours (when supported) and a progress bar. */
final class Term
{
    private readonly bool $colors;

    public function __construct()
    {
        $this->colors = stream_isatty(STDOUT) && getenv('NO_COLOR') === false;
    }

    public function green(string $text): string
    {
        return $this->wrap('32', $text);
    }

    public function red(string $text): string
    {
        return $this->wrap('31', $text);
    }

    public function yellow(string $text): string
    {
        return $this->wrap('33', $text);
    }

    public function cyan(string $text): string
    {
        return $this->wrap('36', $text);
    }

    public function bold(string $text): string
    {
        return $this->wrap('1', $text);
    }

    public function dim(string $text): string
    {
        return $this->wrap('2', $text);
    }

    public function clear(): void
    {
        if (stream_isatty(STDOUT)) {
            echo "\033[2J\033[H";
        }
    }

    public function progress(int $done, int $total, int $width = 40): string
    {
        $filled = $total === 0 ? 0 : intdiv($done * $width, $total);

        return 'Progress: [' . $this->green(str_repeat('#', $filled)) . str_repeat('-', $width - $filled) . "] $done/$total";
    }

    private function wrap(string $code, string $text): string
    {
        return $this->colors ? "\033[{$code}m{$text}\033[0m" : $text;
    }
}
