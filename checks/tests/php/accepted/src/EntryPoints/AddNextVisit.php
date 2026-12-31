<?php

declare(strict_types=1);

namespace Accepted\EntryPoints;

use Accepted\VisitQueries;
use Orbel\Http\Server\Middleware;
use Override;

final readonly class AddNextVisit implements Middleware
{
    public function __construct(private VisitQueries $visits) {}

    /** @return array<mixed> */
    #[Override]
    public function handle(mixed $answer): array
    {
        return [$answer, $this->visits->nextVisit()];
    }
}
