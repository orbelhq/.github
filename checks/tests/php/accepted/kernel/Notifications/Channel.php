<?php

declare(strict_types=1);

namespace Orbel\Notifications;

use Orbel\Composition\Container\Container;
use ReflectionMethod;

/** Stands for the class of the core that has this name. */
final readonly class Channel
{
    /** @param array<string> $companies */
    private function __construct(private array $companies) {}

    public static function sms(string ...$companies): self
    {
        return new self($companies);
    }

    /** @return array<mixed> */
    public function send(Notification $notification, string $city): array
    {
        $message = new ReflectionMethod($notification, 'toSms')->invoke($notification, $city);

        return array_map(
            static fn(string $company): mixed
                => new ReflectionMethod($company, 'send')->invoke(Container::build($company), $message),
            $this->companies,
        );
    }
}
