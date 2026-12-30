<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\ConfirmVisit;
use Orbel\Webhooks\Webhook;
use PHPUnit\Framework\TestCase;

final class ConfirmVisitTest extends TestCase
{
    public function testAWebhookRunsTheActionOfItsType(): void
    {
        $webhook = Webhook::receive('/v1/webhooks/visits', 'VISIT_WEBHOOK_SECRET')
            ->on('visit.confirmed', ConfirmVisit::class);

        self::assertSame('The visit in Bouaké is confirmed.', $webhook->answer('Bouaké'));
    }

    public function testTheFileOfTheWebhooksIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitWebhooks.php');
    }
}
