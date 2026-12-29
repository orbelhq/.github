<?php

declare(strict_types=1);

namespace Orbel\Routing;

/** Stands for the class of the core that has this name. */
final readonly class Route
{
    private function __construct(public string $address, public string $action, public string $method) {}

    public static function get(string $address, string $action, string $method = 'run'): self
    {
        return new self($address, $action, $method);
    }

    public function answer(): mixed
    {
        return new ($this->action)()->{$this->method}();
    }

    public function feature(string $name, string $otherwise): self
    {
        return new self($this->address . '#' . $name, $otherwise, $this->method);
    }
}
