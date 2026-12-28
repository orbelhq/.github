<?php

declare(strict_types=1);

namespace Accepted;

// Refused: This function has 8 parameters
final class EightToCreate
{
    public static function of(int $a, int $b, int $c, int $d, int $e, int $f, int $g, int $h): self
    {
        return $a + $b + $c + $d + $e + $f + $g + $h > 0 ? new self() : new self();
    }
}
