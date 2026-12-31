<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PHPStan\Reflection\ReflectionProvider;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;
use Throwable;

/** The core builds the classes of a layer, except errors and views, with other classes and interfaces only (I1). */
final class BuiltClasses extends ReflectionBasedMemberUsageProvider
{
    private const string LAYER = '/\\\\(?:Application|EntryPoints|Infrastructure)\\\\/';

    public function __construct(private readonly ReflectionProvider $reflection) {}

    #[Override]
    protected function shouldMarkMethodAsUsed(ReflectionMethod $method): ?VirtualUsageData
    {
        $isBuilt = $method->isConstructor()
            && $method->isPublic()
            && self::isOfALayer($method->getDeclaringClass())
            && array_all($method->getParameters(), $this->receivesABuiltClass(...));

        return $isBuilt ? VirtualUsageData::withNote('The core builds it.') : null;
    }

    /** @param ReflectionClass<object> $class */
    private static function isOfALayer(ReflectionClass $class): bool
    {
        return preg_match(self::LAYER, $class->getName()) === 1
            && !$class->isSubclassOf('Orbel\Application\View')
            && !$class->isSubclassOf(Throwable::class);
    }

    private function receivesABuiltClass(ReflectionParameter $parameter): bool
    {
        $type = $parameter->getType();

        if (!$type instanceof ReflectionNamedType || !$this->reflection->hasClass($type->getName())) {
            return false;
        }

        $class = $this->reflection->getClass($type->getName());

        return !$class->isBuiltin() && !$class->isEnum();
    }
}
