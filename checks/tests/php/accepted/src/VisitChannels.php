<?php

declare(strict_types=1);

use Accepted\VisitPhone;
use Orbel\Notifications\Channel;

Channel::sms(VisitPhone::class);
