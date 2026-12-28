<?php

declare(strict_types=1);

namespace Accepted;

final readonly class LongVisit
{
    public function run(): VisitView
    {
        return new VisitView('Korhogo', 90);
    }
}
