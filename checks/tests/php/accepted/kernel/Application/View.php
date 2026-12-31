<?php

declare(strict_types=1);

namespace Orbel\Application;

use Orbel\Domain\AggregateRoot;
use ReflectionClass;

/** Stands for the class of the core that has this name. */
abstract readonly class View
{
    final public static function fields(): int
    {
        return count(get_class_vars(static::class));
    }

    final public static function of(AggregateRoot $aggregate): static
    {
        return new ReflectionClass(static::class)->newInstanceArgs(get_object_vars($aggregate));
    }
}
