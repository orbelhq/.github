<?php

declare(strict_types=1);

namespace Accepted;

// Refused: is longer than 120 characters
final readonly class LongLine
{
    public function text(): string
    {
        return 'nobody reads the end of a line without moving the page to the right and then back to the left for the n';
    }
}
