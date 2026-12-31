<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Infrastructure\VisitPager;
use Accepted\VisitNotification;
use Accepted\VisitPhone;
use Orbel\Notifications\Channel;
use PHPUnit\Framework\TestCase;

final class VisitNotificationTest extends TestCase
{
    public function testEachCompanyReceivesTheMessageOfItsChannel(): void
    {
        $channel = Channel::sms(VisitPhone::class, VisitPager::class);

        self::assertSame(
            ['Sent: A visit is planned in Bouaké.', 'Paged from Abidjan: A visit is planned in Bouaké.'],
            $channel->send(new VisitNotification(), 'Bouaké'),
        );
    }

    public function testTheFileOfTheChannelsIsRead(): void
    {
        self::assertSame(1, require __DIR__ . '/../src/VisitChannels.php');
    }
}
