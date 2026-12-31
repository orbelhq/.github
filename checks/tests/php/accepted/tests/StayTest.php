<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Basket;
use Accepted\BookStay;
use Accepted\BookStayInput;
use Accepted\Domain\Agency;
use Accepted\Domain\Bed;
use Accepted\Domain\City;
use Accepted\Domain\Night;
use Accepted\Domain\Period;
use Accepted\StayQueries;
use Orbel\Cache\RememberedQuery;
use Orbel\Http\Client\HttpResponse;
use Orbel\Persistence\Database;
use Orbel\Persistence\PageReader;
use Orbel\Persistence\Reads;
use PHPUnit\Framework\TestCase;

final class StayTest extends TestCase
{
    public function testAnActionShowsTheAggregateThatItBooked(): void
    {
        $input = new BookStayInput();
        $input->agency = Agency::filled('Baobab');
        $input->nights = [Night::filled('2026-12-31')];

        self::assertSame('2026-12-31', new BookStay()->run($input)->nights[0]->date ?? '');
    }

    public function testAQueryReadsAView(): void
    {
        $reads = new Reads(['agent' => 'website', 'bed' => Bed::filled(2)]);

        self::assertSame(2, new StayQueries()->nextStay($reads)->bed?->number);
    }

    public function testAQueryReadsAPage(): void
    {
        self::assertSame('desk', new StayQueries()->pastStays(new PageReader(['agent' => 'desk']))->agent);
    }

    public function testAQueryRemembersAView(): void
    {
        self::assertSame(3, new StayQueries()->count(new RememberedQuery(['count' => 3]))->count);
    }

    public function testADatabaseGivesAnAggregateBack(): void
    {
        $row = ['agent' => 'desk', 'period' => Period::filled('2026-12-31'), 'nights' => [], 'guests' => []];

        self::assertSame([], new StayQueries()->stored(new Database($row))->nights);
    }

    public function testAServiceAnswers(): void
    {
        self::assertSame(31, new StayQueries()->weather(new HttpResponse(['degrees' => 31])));
    }

    public function testAnEmptyAggregateIsCreated(): void
    {
        self::assertSame(0, Basket::at('Bouaké')->count);
    }

    public function testAnAddressHoldsAValue(): void
    {
        self::assertSame('Bouaké', new StayQueries()->city(City::filled('Bouaké')));
    }
}
