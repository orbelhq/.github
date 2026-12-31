<?php

// Refused: Unused Accepted\Domain\Events\UnannouncedEvent::__construct

declare(strict_types=1);

namespace Accepted\Domain\Events;

use Orbel\Jobs\Listen;

final readonly class UnannouncedEvent
{
    /** A listener receives it, but nobody announces it. */
    public function __construct(public string $place) {}
}

final readonly class ForgottenListener
{
    public function run(UnannouncedEvent $event): string
    {
        return $event->place;
    }
}

Listen::to('UnannouncedEvent', ForgottenListener::class);
