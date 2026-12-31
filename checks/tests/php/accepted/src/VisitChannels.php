<?php

declare(strict_types=1);

use Accepted\VisitPager;
use Accepted\VisitPhone;
use Orbel\Notifications\Channel;

Channel::sms(VisitPhone::class, VisitPager::class);
