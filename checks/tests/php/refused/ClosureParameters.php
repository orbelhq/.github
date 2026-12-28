<?php

declare(strict_types=1);

namespace Accepted;

// Refused: This function has 4 parameters
final class ClosureParameters
{
    public function make(): callable
    {
        return static fn(int $a, int $b, int $c, int $d): int => $a + $b + $c + $d;
    }
}
