<?php

declare(strict_types=1);

namespace Accepted;

// Refused: 3 levels of nesting
final class DeeplyNested
{
    public function sum(array $rows): int
    {
        $sum = 0;
        foreach ($rows as $row) {
            foreach ($row as $cell) {
                if ($cell > 0) {
                    $sum += $cell;
                }
            }
        }

        return $sum;
    }
}
