<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Persistence\Reads;

final readonly class StayQueries
{
    public function __construct(private Reads $reads) {}

    public function nextStay(): StayView
    {
        return $this->reads->get(StayView::class);
    }
}
