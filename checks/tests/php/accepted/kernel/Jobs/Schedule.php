<?php

declare(strict_types=1);

namespace Orbel\Jobs;

/** Stands for the class of the core that has this name. */
final readonly class Schedule
{
    private function __construct(
        public string $time,
        public string $action,
        public string $queries,
        public string $method,
    ) {}

    public static function daily(string $time, string $action): self
    {
        return new self($time, $action, '', '');
    }

    public function each(string $queries, string $method): self
    {
        return new self($this->time, $this->action, $queries, $method);
    }

    /** @return list<mixed> */
    public function start(): array
    {
        return array_map(new ($this->action)()->run(...), new ($this->queries)()->{$this->method}());
    }
}
