<?php

declare(strict_types=1);

namespace Accepted;

final readonly class VisitQueries
{
    public function nextVisit(): VisitView
    {
        return new VisitView('Abidjan', 30);
    }
}
