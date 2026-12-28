<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core shows every public field of a view. */
final class ViewFields extends ReflectionBasedMemberUsageProvider
{
    #[Override]
    protected function shouldMarkPropertyAsRead(ReflectionProperty $property): ?VirtualUsageData
    {
        $isShown = $property->isPublic() && $property->getDeclaringClass()->isSubclassOf('Orbel\Kernel\Action\View');

        return $isShown ? VirtualUsageData::withNote('The core shows it.') : null;
    }
}
