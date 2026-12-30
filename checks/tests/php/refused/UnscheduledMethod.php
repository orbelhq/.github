<?php

// Refused: Unused Accepted\UnscheduledMethod::forgotten

declare(strict_types=1);

namespace Accepted;

use Orbel\Jobs\Schedule;

final readonly class UnscheduledMethod
{
    /** @return list<string> */
    public function listCities(): array
    {
        return ['A schedule names this query.'];
    }

    public function forgotten(): string
    {
        return 'No schedule names this one.';
    }
}

Schedule::daily('03:00', ForgetVisit::class)->each(UnscheduledMethod::class, 'listCities');
