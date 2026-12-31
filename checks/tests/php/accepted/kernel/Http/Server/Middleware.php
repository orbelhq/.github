<?php

declare(strict_types=1);

namespace Orbel\Http\Server;

/** Stands for the interface of the core that has this name. */
interface Middleware
{
    public function handle(mixed $answer): mixed;
}
