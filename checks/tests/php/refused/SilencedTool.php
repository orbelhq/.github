<?php

declare(strict_types=1);

namespace Accepted;

// Refused: A check is never silenced
final class SilencedTool
{
    public function read(): int
    {
        return strlen(null); // @phpstan-ignore argument.type
    }
}
