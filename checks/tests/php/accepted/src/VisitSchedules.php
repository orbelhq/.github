<?php

declare(strict_types=1);

use Accepted\ForgetVisit;
use Accepted\OldVisits;
use Orbel\Jobs\Schedule;

Schedule::daily('03:00', ForgetVisit::class)->each(OldVisits::class, 'listOldVisits');
