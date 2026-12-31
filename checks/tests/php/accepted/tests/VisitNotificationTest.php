<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\VisitNotification;
use Accepted\VisitPost;
use Orbel\Notifications\Notifier;
use PHPUnit\Framework\TestCase;

final class VisitNotificationTest extends TestCase
{
    public function testACompanyReceivesTheMessageOfAChannel(): void
    {
        $post = new VisitPost();

        new Notifier($post)->send(new VisitNotification(), 'toLetter', 'Bouaké');

        self::assertSame(['Bouaké'], $post->cities);
    }
}
