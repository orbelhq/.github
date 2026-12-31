<?php

declare(strict_types=1);

namespace Orbel\Notifications;

/** Stands for the interface of the core that has this name. */
interface Message
{
    public ?string $to { get; }
}
