<?php

declare(strict_types=1);

use Accepted\ConfirmVisit;
use Orbel\Http\Webhooks\Webhook;

Webhook::receive('/v1/webhooks/visits', 'VISIT_WEBHOOK_SECRET')->on('visit.confirmed', ConfirmVisit::class);
