<?php

declare(strict_types=1);

namespace Accepted;

final readonly class PlanVisit
{
    public function run(PlanVisitInput $input): string
    {
        return $input->startsAt->format('Y-m-d') . ' ' . implode(', ', $input->phones);
    }
}
