<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Bed;
use Accepted\BookStay;
use Accepted\BookStayInput;
use Accepted\Night;
use Accepted\StayQueries;
use Orbel\Persistence\Reads;
use PHPUnit\Framework\TestCase;

final class StayTest extends TestCase
{
    public function testAnActionShowsTheAggregateThatItBooked(): void
    {
        $input = new BookStayInput();
        $input->nights = [Night::filled('2026-12-31')];

        self::assertSame('2026-12-31', new BookStay()->run($input)->nights[0]->date ?? '');
    }

    public function testAQueryReadsAView(): void
    {
        $stays = new StayQueries(new Reads(['agent' => 'website', 'bed' => Bed::filled(2)]));

        self::assertSame('website', $stays->nextStay()->agent);
    }
}
