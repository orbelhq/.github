<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PHPStan\Reflection\ExtendedPropertyReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;
use ReflectionClass;
use ReflectionParameter;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core stores each field that the constructor of an aggregate, an entity or a value receives, even private (D1). */
final class StoredFields extends ReflectionBasedMemberUsageProvider implements ReadWritePropertiesExtension
{
    public function __construct(private readonly ReflectionProvider $reflection) {}

    #[Override]
    public function isAlwaysRead(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return $this->isStored($property->getDeclaringClass()->getNativeReflection(), $propertyName);
    }

    #[Override]
    public function isAlwaysWritten(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    #[Override]
    public function isInitialized(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    #[Override]
    protected function shouldMarkPropertyAsRead(ReflectionProperty $property): ?VirtualUsageData
    {
        return $this->isStored($property->getDeclaringClass(), $property->getName())
            ? VirtualUsageData::withNote('The core stores it.')
            : null;
    }

    /** @param ReflectionClass<object> $class */
    private function isStored(ReflectionClass $class, string $field): bool
    {
        $received = $class->getConstructor()?->getParameters() ?? [];
        $isReceived = static fn(ReflectionParameter $one): bool => $one->getName() === $field;

        return array_any($received, $isReceived)
            && (self::isStoredByItsParent($class) || array_any(
                $received,
                fn(ReflectionParameter $one): bool => $this->isEntity($class, $one),
            ));
    }

    /** @param ReflectionClass<object> $class */
    private static function isStoredByItsParent(ReflectionClass $class): bool
    {
        return $class->isSubclassOf('Orbel\Domain\AggregateRoot') || $class->isSubclassOf('Orbel\Domain\ValueObject');
    }

    /** An item of the list of an aggregate extends nothing: its identifier tells it. */
    private function isEntity(ReflectionClass $class, ReflectionParameter $received): bool
    {
        $type = (string) $received->getType();

        return str_contains($class->getName(), '\Domain\\')
            && $received->getName() === 'id'
            && $this->reflection->hasClass($type)
            && $this->reflection->getClass($type)->is('Orbel\Domain\Identifier');
    }
}
