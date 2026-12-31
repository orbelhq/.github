<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Notifications\Notification;

final readonly class VisitNotification extends Notification
{
    public function toLetter(string $city): VisitMessage
    {
        return new VisitMessage($city);
    }
}
