<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core shows and stores each public field of a view and of a value. */
final class ViewFields extends ReflectionBasedMemberUsageProvider
{
    #[Override]
    protected function shouldMarkPropertyAsRead(ReflectionProperty $property): ?VirtualUsageData
    {
        $class = $property->getDeclaringClass();
        $isShown = $class->isSubclassOf('Orbel\Application\View') || $class->isSubclassOf('Orbel\Domain\ValueObject');

        return $property->isPublic() && $isShown
            ? VirtualUsageData::withNote('The core shows it, or stores it.')
            : null;
    }
}
