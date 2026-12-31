<?php

declare(strict_types=1);

namespace Orbel\Notifications;

use ReflectionMethod;

/** Stands for the class of the core that has this name. */
final readonly class Channel
{
    private function __construct(private string $company) {}

    public static function sms(string $company): self
    {
        return new self($company);
    }

    public function send(Notification $notification, string $city): mixed
    {
        $message = new ReflectionMethod($notification, 'toSms')->invoke($notification, $city);

        return new ReflectionMethod($this->company, 'send')->invoke(new ($this->company)(), $message);
    }
}
