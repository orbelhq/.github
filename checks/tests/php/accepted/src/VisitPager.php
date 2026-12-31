<?php

declare(strict_types=1);

namespace Accepted;

final readonly class VisitPager
{
    public function send(string $text): string
    {
        return "Paged: {$text}";
    }
}
