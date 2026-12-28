<?php

declare(strict_types=1);

namespace Accepted;

// Refused: Remove useless "else"
final class UselessElse
{
    public function sign(int $n): string
    {
        if ($n < 0) {
            return '-';
        } else {
            return '+';
        }
    }
}
