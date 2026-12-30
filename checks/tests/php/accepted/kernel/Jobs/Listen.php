<?php

declare(strict_types=1);

namespace Orbel\Jobs;

/** Stands for the class of the core that has this name. */
final readonly class Listen
{
    private function __construct(public string $event, public string $action) {}

    public static function to(string $event, string $action): self
    {
        return new self($event, $action);
    }

    public function send(object $event): mixed
    {
        return new ($this->action)()->run(...get_object_vars($event));
    }
}
