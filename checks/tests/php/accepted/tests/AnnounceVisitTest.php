<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\AnnounceVisit;
use Accepted\Domain\Events\VisitPlanned;
use Orbel\Jobs\Listen;
use PHPUnit\Framework\TestCase;

final class AnnounceVisitTest extends TestCase
{
    public function testAListenerRunsItsActionWithTheFieldsOfTheEvent(): void
    {
        $listener = Listen::to('VisitPlanned', AnnounceVisit::class);

        self::assertSame('A visit is planned in Bouaké.', $listener->send(new VisitPlanned('Bouaké')));
    }

    public function testTheFileOfTheListenersIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitListeners.php');
    }
}
