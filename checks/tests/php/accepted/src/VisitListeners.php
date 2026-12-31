<?php

declare(strict_types=1);

use Accepted\AnnounceVisit;
use Accepted\VisitNotification;
use Accepted\WelcomeVisitor;
use Orbel\Jobs\Listen;

Listen::to('VisitPlanned', AnnounceVisit::class);
Listen::to('VisitPlanned', VisitNotification::class);
Listen::to('VisitPlanned', WelcomeVisitor::class);
