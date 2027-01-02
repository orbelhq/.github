<?php

declare(strict_types=1);

namespace Accepted;

// Refused: Each class must be in a file by itself
final readonly class TwoClasses
{
    public function __construct(public string $name) {}
}

interface SecondClass
{
    public function name(): string;
}
