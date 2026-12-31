<?php

// Refused: Unused Accepted\Application\UnbuiltDate::__construct

declare(strict_types=1);

namespace Accepted\Application;

use DateTimeImmutable;
use Orbel\Jobs\Listen;

final readonly class UnbuiltDate
{
    /** The core builds no class of PHP. */
    public function __construct(private DateTimeImmutable $day) {}

    public function run(): string
    {
        return $this->day->format('Y-m-d');
    }
}

Listen::to('VisitPlanned', UnbuiltDate::class);
