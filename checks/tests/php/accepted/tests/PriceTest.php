<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Parcel;
use Accepted\Price;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class PriceTest extends TestCase
{
    public function testTotalAddsEveryPrice(): void
    {
        $total = Price::total([new Price(200, 'EUR'), new Price(50, 'EUR')], 'EUR');

        self::assertSame(250, $total->cents);
    }

    public function testTotalRefusesAnotherCurrency(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Price::total([new Price(200, 'USD')], 'EUR');
    }

    public function testRefusesANegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Price(-1, 'EUR');
    }

    public function testParcelKeepsItsFields(): void
    {
        $parcel = new Parcel('Ann', '1 Main Street', 'Abidjan', 'CI', 500, 10, 20, 30);

        self::assertSame(
            ['Ann', '1 Main Street', 'Abidjan', 'CI', 500, 10, 20, 30],
            [
                $parcel->recipient,
                $parcel->street,
                $parcel->city,
                $parcel->country,
                $parcel->grams,
                $parcel->width,
                $parcel->height,
                $parcel->depth,
            ],
        );
    }
}
