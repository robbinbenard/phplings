<?php

declare(strict_types=1);

namespace Phplings;

/** Progress of the learner, kept in .phplings-state.json. */
final class State
{
    private ?string $current = null;

    /** @var array<string, true> */
    private array $done = [];

    public function __construct(private readonly string $file)
    {
        $json = @file_get_contents($file);
        $data = $json === false ? null : json_decode($json, true);
        if (is_array($data)) {
            $this->current = is_string($data['current'] ?? null) ? $data['current'] : null;
            foreach ((array) ($data['done'] ?? []) as $name) {
                $this->done[(string) $name] = true;
            }
        }
    }

    public function current(): ?string
    {
        return $this->current;
    }

    public function setCurrent(?string $name): void
    {
        $this->current = $name;
        $this->save();
    }

    public function isDone(string $name): bool
    {
        return isset($this->done[$name]);
    }

    public function setDone(string $name, bool $done = true): void
    {
        if ($done) {
            $this->done[$name] = true;
        } else {
            unset($this->done[$name]);
        }
        $this->save();
    }

    private function save(): void
    {
        file_put_contents(
            $this->file,
            json_encode(['current' => $this->current, 'done' => array_keys($this->done)], JSON_PRETTY_PRINT) . "\n",
        );
    }
}
