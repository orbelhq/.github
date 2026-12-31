<?php

declare(strict_types=1);

namespace Accepted\Infrastructure;

use Accepted\VisitQueries;

final readonly class VisitPager
{
    public function __construct(private VisitQueries $visits) {}

    public function send(string $text): string
    {
        return "Paged from {$this->visits->nextVisit()->place}: {$text}";
    }
}
