<?php

declare(strict_types=1);

namespace Accepted\Application;

use Accepted\VisitQueries;
use Accepted\VisitView;

final readonly class ReadNextVisit
{
    public function __construct(private VisitQueries $visits) {}

    public function run(): VisitView
    {
        return $this->visits->nextVisit();
    }
}
