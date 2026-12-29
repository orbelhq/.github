<?php

declare(strict_types=1);

namespace Orbel\Application;

/** Stands for the class of the core that has this name. */
abstract readonly class View
{
    final public static function fields(): int
    {
        return count(get_class_vars(static::class));
    }
}
