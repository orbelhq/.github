<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Application\ReadNextVisit;
use Accepted\EntryPoints\AddNextVisit;
use Accepted\LongVisit;
use Accepted\RoomView;
use Accepted\ShortVisit;
use Accepted\SqlRoomQueries;
use Accepted\VisitQueries;
use Accepted\VisitView;
use Orbel\Routing\Route;
use PHPUnit\Framework\TestCase;

final class VisitTest extends TestCase
{
    public function testARouteAnswersWithTheMethodThatItNames(): void
    {
        $route = Route::get('/v1/visits/next', VisitQueries::class, 'nextVisit');

        self::assertEquals(new VisitView('Abidjan', 30), $route->answer());
    }

    public function testARouteRunsItsAction(): void
    {
        $route = Route::get('/v1/visits/short', ShortVisit::class);

        self::assertEquals(new VisitView('Bouaké', 10), $route->answer());
    }

    public function testARouteBuildsItsActionWithWhatItAsksFor(): void
    {
        $route = Route::get('/v1/visits/first', ReadNextVisit::class);

        self::assertEquals(new VisitView('Abidjan', 30), $route->answer());
    }

    public function testAMiddlewareChangesAnAnswer(): void
    {
        $middleware = Route::globalMiddleware(AddNextVisit::class);

        self::assertEquals(['Ready.', new VisitView('Abidjan', 30)], $middleware->handle('Ready.'));
    }

    public function testAnotherActionAnswersUntilTheFeatureIsOpen(): void
    {
        $route = Route::get('/v1/visits/short', ShortVisit::class)
            ->feature('short-visits', otherwise: LongVisit::class);

        self::assertEquals(new VisitView('Korhogo', 90), $route->answer());
    }

    public function testAViewCountsItsFields(): void
    {
        self::assertSame(8, RoomView::fields());
    }

    public function testTheClassBehindTheInterfaceFindsARoom(): void
    {
        self::assertSame('Baobab', new SqlRoomQueries()->freeRoom()->name);
    }

    public function testTheFileOfTheRoutesIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitRoutes.php');
    }

    public function testTheProgramSaysThatItIsReady(): void
    {
        $this->expectOutputString('Ready.' . PHP_EOL);

        require __DIR__ . '/../bin/console.php';
    }
}
