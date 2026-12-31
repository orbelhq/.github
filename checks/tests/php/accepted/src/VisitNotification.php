<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Notifications\Notification;

final readonly class VisitNotification extends Notification
{
    public function toSms(string $city): string
    {
        return "A visit is planned in {$city}.";
    }
}
