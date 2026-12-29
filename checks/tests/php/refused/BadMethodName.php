<?php

declare(strict_types=1);

namespace Accepted;

// Refused: is not in camel caps format

final class BadMethodName
{
    public function total_price(): int
    {
        return 3;
    }
}
