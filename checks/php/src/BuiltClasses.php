<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core builds the classes of a layer whose constructor receives only classes and interfaces (I1). */
final class BuiltClasses extends ReflectionBasedMemberUsageProvider
{
    private const string LAYER = '/\\\\(?:Application|EntryPoints|Infrastructure)\\\\/';

    #[Override]
    protected function shouldMarkMethodAsUsed(ReflectionMethod $method): ?VirtualUsageData
    {
        $isBuilt = $method->isConstructor()
            && $method->isPublic()
            && preg_match(self::LAYER, $method->class) === 1
            && !$method->getDeclaringClass()->isSubclassOf('Orbel\Application\View')
            && array_all($method->getParameters(), self::receivesAnObject(...));

        return $isBuilt ? VirtualUsageData::withNote('The core builds it.') : null;
    }

    private static function receivesAnObject(ReflectionParameter $parameter): bool
    {
        $type = $parameter->getType();

        return $type instanceof ReflectionNamedType && !$type->isBuiltin();
    }
}
