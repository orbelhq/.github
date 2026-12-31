<?php

// Refused: Unused Accepted\UnsentNotification::toSms

declare(strict_types=1);

namespace Accepted;

use Orbel\Notifications\Notification;

final readonly class UnsentNotification extends Notification
{
    public function toSms(string $city): string
    {
        return "No listener sends this message to {$city}.";
    }
}
