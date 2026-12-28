<?php

declare(strict_types=1);

namespace Accepted;

// Refused: too much effort to read
final class HardToRead
{
    public function read(array $a, bool $b, bool $c): int
    {
        $n = 0;
        foreach ($a as $x) {
            if ($x && $b || $c) { $n++; } elseif ($x || $b && $c) { $n--; } else { $n = $b && $c || $x ? 1 : 2; }
        }
        foreach ($a as $x) {
            if ($x && $b || $c) { $n++; } else { $n = $b ? 1 : 2; }
        }
        return $n;
    }
}
