<?php

declare(strict_types=1);

namespace Accepted;

use DateTimeImmutable;

final class PlanVisitInput
{
    public DateTimeImmutable $startsAt;

    /** @var list<string> */
    public array $phones;
}
