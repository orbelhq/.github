<?php

declare(strict_types=1);

namespace Accepted;

abstract class Work
{
    final public function run(): string
    {
        return static::class;
    }
}

// Refused: This function has 8 parameters
final class WorkInTheParent extends Work
{
    public function __construct(
        public readonly int $first,
        public readonly int $second,
        public readonly int $third,
        public readonly int $fourth,
        public readonly int $fifth,
        public readonly int $sixth,
        public readonly int $seventh,
        public readonly int $eighth,
    ) {}
}
