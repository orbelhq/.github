<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\PriceId;
use PHPUnit\Framework\TestCase;

final class PriceIdTest extends TestCase
{
    public function testAnIdentifierIsMadeByItsOwnClass(): void
    {
        self::assertSame('p-1', PriceId::of('p-1')->value);
    }
}
