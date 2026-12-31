<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Application\View;

final readonly class StayCountView extends View
{
    public function __construct(public int $count) {}
}
