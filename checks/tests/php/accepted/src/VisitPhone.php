<?php

declare(strict_types=1);

namespace Accepted;

final readonly class VisitPhone
{
    public function send(string $text): string
    {
        return "Sent: {$text}";
    }
}
