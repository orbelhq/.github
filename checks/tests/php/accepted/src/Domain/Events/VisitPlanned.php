<?php

declare(strict_types=1);

namespace Accepted\Domain\Events;

final readonly class VisitPlanned
{
    public function __construct(public string $city) {}
}
