<?php

declare(strict_types=1);

namespace Accepted;

// Refused: missingType.iterableValue
final class UntypedValue
{
    public function first(array $rows): int
    {
        return count($rows);
    }
}
