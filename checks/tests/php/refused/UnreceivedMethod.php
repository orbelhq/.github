<?php

// Refused: Unused Accepted\UnreceivedMethod::forgotten

declare(strict_types=1);

namespace Accepted;

use Orbel\Http\Webhooks\Webhook;

final readonly class UnreceivedMethod
{
    public function run(): string
    {
        return 'A webhook names this action.';
    }

    public function forgotten(): string
    {
        return 'No webhook runs this one.';
    }
}

Webhook::receive('/v1/webhooks/visits', 'VISIT_WEBHOOK_SECRET')->on('visit.confirmed', UnreceivedMethod::class);
