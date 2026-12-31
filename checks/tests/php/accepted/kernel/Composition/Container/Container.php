<?php

declare(strict_types=1);

namespace Orbel\Composition\Container;

use ReflectionMethod;
use ReflectionParameter;

/** Stands for the class of the core that has this name. */
final readonly class Container
{
    public static function build(string $class): object
    {
        $asked = method_exists($class, '__construct')
            ? new ReflectionMethod($class, '__construct')->getParameters()
            : [];

        return new $class(...array_map(
            static fn(ReflectionParameter $parameter): object => self::build((string) $parameter->getType()),
            $asked,
        ));
    }
}
