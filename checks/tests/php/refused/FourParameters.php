<?php

declare(strict_types=1);

namespace Accepted;

// Refused: This function has 4 parameters
final class FourParameters
{
    public function send(string $to, string $from, string $title, string $text): string
    {
        return $to . $from . $title . $text;
    }
}
