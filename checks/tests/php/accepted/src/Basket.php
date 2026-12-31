<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Domain\AggregateRoot;

final class Basket extends AggregateRoot
{
    private function __construct(private readonly string $place, public readonly int $count) {}

    public static function at(string $place): self
    {
        return new self($place, 0);
    }
}
