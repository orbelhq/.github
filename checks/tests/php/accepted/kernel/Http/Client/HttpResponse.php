<?php

declare(strict_types=1);

namespace Orbel\Http\Client;

use ReflectionClass;

/** Stands for the class of the core that has this name. */
final readonly class HttpResponse
{
    /** @param array<string, mixed> $fields */
    public function __construct(private array $fields) {}

    /**
     * @template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function read(string $class): object
    {
        $object = new ReflectionClass($class)->newInstanceWithoutConstructor();
        new ReflectionClass($class)->getConstructor()?->invokeArgs($object, $this->fields);

        return $object;
    }
}
