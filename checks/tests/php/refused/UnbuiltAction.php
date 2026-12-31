<?php

// Refused: Unused Accepted\Application\UnbuiltAction::__construct

declare(strict_types=1);

namespace Accepted\Application;

use Orbel\Jobs\Listen;

final readonly class UnbuiltAction
{
    /** The core has no text to give to a constructor. */
    public function __construct(private string $city) {}

    public function run(): string
    {
        return $this->city;
    }
}

Listen::to('VisitPlanned', UnbuiltAction::class);
