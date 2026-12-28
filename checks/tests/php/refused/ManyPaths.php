<?php

declare(strict_types=1);

namespace Accepted;

// Refused: paths, and the limit is 10
final class ManyPaths
{
    public function name(int $n): string
    {
        if ($n === 0) { return '0'; }
        if ($n === 1) { return '1'; }
        if ($n === 2) { return '2'; }
        if ($n === 3) { return '3'; }
        if ($n === 4) { return '4'; }
        if ($n === 5) { return '5'; }
        if ($n === 6) { return '6'; }
        if ($n === 7) { return '7'; }
        if ($n === 8) { return '8'; }
        if ($n === 9) { return '9'; }
        if ($n === 10) { return '10'; }
        return '';
    }
}
