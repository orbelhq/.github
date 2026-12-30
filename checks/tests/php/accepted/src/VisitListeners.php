<?php

declare(strict_types=1);

use Accepted\AnnounceVisit;
use Orbel\Jobs\Listen;

Listen::to('VisitPlanned', AnnounceVisit::class);
