<?php

// Refused: Unused Accepted\UnnamedCompany::send

declare(strict_types=1);

namespace Accepted;

final readonly class UnnamedCompany
{
    public function send(string $text): string
    {
        return "No channel names the company of {$text}.";
    }
}
