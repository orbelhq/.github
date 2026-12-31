<?php

// Refused: Unused Accepted\Application\UnbuiltView::__construct

declare(strict_types=1);

namespace Accepted\Application;

use Accepted\VisitView;
use Orbel\Application\View;

final readonly class UnbuiltView extends View
{
    public function __construct(public VisitView $visit) {}
}
