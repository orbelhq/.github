<?php

declare(strict_types=1);

namespace Orbel\Domain;

use ReflectionClass;
use UnitEnum;

/** Stands for the class of the core that has this name. */
abstract readonly class ValueObject
{
    final public static function filled(int|string|UnitEnum $value): static
    {
        return new ReflectionClass(static::class)->newInstance($value);
    }
}
