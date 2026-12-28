<?php

declare(strict_types=1);

namespace Accepted;

final readonly class ShortVisit
{
    public function run(): VisitView
    {
        return new VisitView('Bouaké', 10);
    }
}
