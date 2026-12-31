<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\AnnounceVisit;
use Accepted\Domain\Events\VisitPlanned;
use Accepted\Domain\Street;
use Accepted\WelcomeVisitor;
use Orbel\Bookings\Events\VisitBooked;
use Orbel\Jobs\Listen;
use PHPUnit\Framework\TestCase;

final class AnnounceVisitTest extends TestCase
{
    public function testAListenerRunsItsActionWithTheFieldsOfTheEvent(): void
    {
        $listener = Listen::to('VisitPlanned', AnnounceVisit::class);

        self::assertSame('A visit is planned in Bouaké.', $listener->send(new VisitPlanned('Bouaké')));
    }

    public function testAListenerReceivesTheEventOfAPackage(): void
    {
        $listener = Listen::to('VisitBooked', AnnounceVisit::class);

        self::assertSame('A visit is planned in Korhogo.', $listener->send(new VisitBooked('Korhogo')));
    }

    public function testAListenerReceivesAValue(): void
    {
        self::assertSame('Welcome to Man.', new WelcomeVisitor()->run(Street::filled('Man')));
    }

    public function testTheFileOfTheListenersIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitListeners.php');
    }
}
