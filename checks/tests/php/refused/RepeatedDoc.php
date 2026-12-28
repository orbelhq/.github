<?php

declare(strict_types=1);

namespace Accepted;

// Refused: This comment repeats the signature
final class RepeatedDoc
{
    /**
     * @param int $n
     * @return int
     */
    public function same(int $n): int
    {
        return $n;
    }
}
