<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\ForgetVisit;
use Accepted\OldVisits;
use Orbel\Jobs\Schedule;
use PHPUnit\Framework\TestCase;

final class ForgetVisitTest extends TestCase
{
    public function testAScheduleRunsItsActionOnEachValueOfItsQuery(): void
    {
        $schedule = Schedule::daily('03:00', ForgetVisit::class)->each(OldVisits::class, 'listOldVisits');

        self::assertSame(['The visit in Bouaké is forgotten.'], $schedule->start());
    }

    public function testTheFileOfTheSchedulesIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitSchedules.php');
    }
}
