<?php

declare(strict_types=1);

namespace Accepted;

abstract readonly class Identifier
{
    final private function __construct(public string $value) {}

    public static function of(string $value): static
    {
        return new static($value);
    }
}
