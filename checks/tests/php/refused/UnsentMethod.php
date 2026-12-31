<?php

// Refused: Unused Accepted\UnsentMethod::send

declare(strict_types=1);

namespace Accepted;

final readonly class UnsentMethod
{
    /** The core gives a message to this method, never a text. */
    public function send(string $text): string
    {
        return $text;
    }
}
