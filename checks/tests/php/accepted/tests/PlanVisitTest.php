<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\PlanVisit;
use Accepted\PlanVisitInput;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class PlanVisitTest extends TestCase
{
    public function testAnActionReadsTheFieldsOfItsInput(): void
    {
        $input = new PlanVisitInput();
        $input->startsAt = new DateTimeImmutable('2026-12-28');
        $input->phones = ['+225 01', '+225 02'];

        self::assertSame('2026-12-28 +225 01, +225 02', new PlanVisit()->run($input));
    }
}
