<?php

declare(strict_types=1);

namespace Accepted;

// Refused: shipmonk.deadMethod
final class DeadMethod
{
    public function nobodyCallsThis(): int
    {
        return 1;
    }
}
