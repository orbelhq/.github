<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedPropertyReflection;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;
use ReflectionClass;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core fills the public fields of an `…Input` with what the caller sends, before the action receives it. */
final class InputFields extends ReflectionBasedMemberUsageProvider implements ReadWritePropertiesExtension
{
    #[Override]
    public function isAlwaysRead(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    #[Override]
    public function isAlwaysWritten(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return $this->isInitialized($property, $propertyName);
    }

    #[Override]
    public function isInitialized(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return $property->isPublic() && self::isInput($property->getDeclaringClass());
    }

    #[Override]
    protected function shouldMarkPropertyAsWritten(ReflectionProperty $property): ?VirtualUsageData
    {
        $isField = $property->isPublic() && self::isInput($property->getDeclaringClass());

        return $isField ? VirtualUsageData::withNote('The core writes it.') : null;
    }

    /** An input only has fields: a class that does more must fill its own. */
    private static function isInput(ClassReflection|ReflectionClass $class): bool
    {
        $native = $class instanceof ClassReflection ? $class->getNativeReflection() : $class;

        return str_ends_with($native->getName(), 'Input') && $native->getMethods() === [];
    }
}
