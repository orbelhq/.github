<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Closure;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ReflectionProvider;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionProperty;

/** A class of the project, with those that its fields hold. */
final readonly class ClassesInside
{
    private const string VIEW = 'Orbel\Application\View';

    private const string LIST_OF = 'Orbel\Domain\ListOf';

    public function __construct(private ReflectionProvider $reflection) {}

    /** @return list<string> */
    public function withItsValues(string $class): array
    {
        return array_keys($this->with($class, self::typeOf(...), []));
    }

    /** @return list<string> */
    public function withTheViewsOfItsLists(string $class): array
    {
        return array_keys($this->with($class, $this->viewOf(...), []));
    }

    /** @return list<string> the classes of its lists */
    public function itemsOf(ClassReflection $class): array
    {
        $items = array_map(self::itemOf(...), self::fields($class));

        return array_values(array_filter($items, $this->reflection->hasClass(...)));
    }

    /** @return list<string> without the events, which the project announces */
    public function receivedBy(string $class, string $method): array
    {
        if (!$this->reflection->hasClass($class) || !$this->reflection->getClass($class)->hasNativeMethod($method)) {
            return [];
        }

        $parameters = $this->reflection->getClass($class)->getNativeReflection()->getMethod($method)->getParameters();
        $received = array_filter(
            array_map(self::typeOf(...), $parameters),
            static fn(string $type): bool => !PublicFields::isEvent($type),
        );

        return array_merge(...array_map($this->withItsValues(...), array_values($received)));
    }

    public function isEnum(string $class): bool
    {
        return $this->reflection->getClass($class)->isEnum();
    }

    /**
     * @param Closure(ReflectionParameter|ReflectionProperty): string $inside
     * @param array<string, true> $found
     * @return array<string, true>
     */
    private function with(string $class, Closure $inside, array $found): array
    {
        $known = $this->reflection->hasClass($class) ? $this->reflection->getClass($class) : null;

        if ($known === null || isset($found[$class]) || $known->isBuiltin()) {
            return $found;
        }

        $found[$class] = true;

        foreach (self::fields($known) as $field) {
            $found = $this->with($inside($field), $inside, $found);
        }

        return $found;
    }

    /** @return list<ReflectionParameter|ReflectionProperty> as the core reads them */
    private static function fields(ClassReflection $class): array
    {
        $native = $class->getNativeReflection();

        return $native->getConstructor()?->getParameters() ?? $native->getProperties(ReflectionProperty::IS_PUBLIC);
    }

    private function viewOf(ReflectionParameter|ReflectionProperty $field): string
    {
        $item = self::itemOf($field);
        $isView = $this->reflection->hasClass($item) && $this->reflection->getClass($item)->is(self::VIEW);

        return $isView ? $item : '';
    }

    private static function typeOf(ReflectionParameter|ReflectionProperty $field): string
    {
        $type = $field->getType();
        $item = self::itemOf($field);

        return $item === '' && $type instanceof ReflectionNamedType ? $type->getName() : $item;
    }

    private static function itemOf(ReflectionParameter|ReflectionProperty $field): string
    {
        $list = $field->getAttributes(self::LIST_OF)[0] ?? null;

        return (string) array_first($list?->getArguments() ?? []);
    }
}
