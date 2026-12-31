<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Application\View;

final readonly class StayView extends View
{
    public function __construct(public string $agent, public ?Bed $bed) {}
}
