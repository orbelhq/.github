<?php

declare(strict_types=1);

namespace Orbel\Notifications;

use ReflectionMethod;

/** Stands for the class of the core that has this name. */
final readonly class Notifier
{
    public function __construct(private object $company) {}

    public function send(Notification $notification, string $channel, string $city): void
    {
        $message = new ReflectionMethod($notification, $channel)->invoke($notification, $city);
        new ReflectionMethod($this->company, 'send')->invoke($this->company, $message);
    }
}
