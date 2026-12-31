<?php

declare(strict_types=1);

namespace Orbel\Http\Webhooks;

/** Stands for the class of the core that has this name. */
final readonly class Webhook
{
    private function __construct(public string $address, public string $secret, public string $action) {}

    public static function receive(string $address, string $secret): self
    {
        return new self($address, $secret, '');
    }

    public function on(string $type, string $action): self
    {
        return new self("{$this->address}#{$type}", $this->secret, $action);
    }

    public function answer(mixed $body): mixed
    {
        return new ($this->action)()->run($body);
    }
}
