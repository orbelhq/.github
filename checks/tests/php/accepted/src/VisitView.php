<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Application\View;

final readonly class VisitView extends View
{
    public function __construct(public string $place, public int $minutes) {}
}
