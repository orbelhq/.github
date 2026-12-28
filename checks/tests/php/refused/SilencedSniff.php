<?php

declare(strict_types=1);

namespace Accepted;

// Refused: A check is never silenced
final class SilencedSniff
{
    public function read(): int
    {
        return 1; // phpcs:ignore
    }
}
