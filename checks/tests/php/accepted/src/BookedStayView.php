<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Night;
use Orbel\Application\View;
use Orbel\Domain\ListOf;

final readonly class BookedStayView extends View
{
    /** @param list<Night> $nights */
    public function __construct(#[ListOf(Night::class)] public array $nights) {}
}
