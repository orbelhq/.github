<?php

declare(strict_types=1);

namespace Orbel\Persistence;

use ReflectionClass;

/** Stands for the class of the core that has this name. */
final readonly class PageReader
{
    /** @param array<string, mixed> $fields */
    public function __construct(private array $fields) {}

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function of(string $class): object
    {
        $object = new ReflectionClass($class)->newInstanceWithoutConstructor();
        new ReflectionClass($class)->getConstructor()?->invokeArgs($object, $this->fields);

        return $object;
    }
}
