<?php

declare(strict_types=1);

namespace Orbel\Bookings\Events;

final readonly class VisitBooked
{
    public function __construct(public string $city) {}
}
