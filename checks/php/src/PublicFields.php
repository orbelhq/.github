<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core shows, stores or sends each public field of a view, of a value and of an event. */
final class PublicFields extends ReflectionBasedMemberUsageProvider
{
    #[Override]
    protected function shouldMarkPropertyAsRead(ReflectionProperty $property): ?VirtualUsageData
    {
        $class = $property->getDeclaringClass();
        $isShown = $class->isSubclassOf('Orbel\Application\View')
            || $class->isSubclassOf('Orbel\Domain\ValueObject')
            || str_contains($class->getName(), '\Domain\Events\\');

        return $property->isPublic() && $isShown
            ? VirtualUsageData::withNote('The core shows, stores or sends it.')
            : null;
    }
}
