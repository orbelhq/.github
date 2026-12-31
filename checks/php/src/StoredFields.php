<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PHPStan\Reflection\ExtendedPropertyReflection;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;
use ReflectionClass;
use ReflectionParameter;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core stores each field that the constructor of an aggregate receives, also a private one (D1). */
final class StoredFields extends ReflectionBasedMemberUsageProvider implements ReadWritePropertiesExtension
{
    #[Override]
    public function isAlwaysRead(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return self::isStored($property->getDeclaringClass()->getNativeReflection(), $propertyName);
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
        return self::isStored($property->getDeclaringClass(), $property->getName())
            ? VirtualUsageData::withNote('The core stores it.')
            : null;
    }

    /** @param ReflectionClass<object> $class */
    private static function isStored(ReflectionClass $class, string $field): bool
    {
        return $class->isSubclassOf('Orbel\Domain\AggregateRoot') && array_any(
            $class->getConstructor()?->getParameters() ?? [],
            static fn(ReflectionParameter $received): bool => $received->getName() === $field,
        );
    }
}
