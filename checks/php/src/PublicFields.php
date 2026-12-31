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
    /** The events of a project, then those of a package. */
    private const string EVENT = '/\\\\Domain\\\\Events\\\\|^Orbel\\\\.+\\\\Events\\\\/';

    public static function isEvent(string $class): bool
    {
        return preg_match(self::EVENT, $class) === 1;
    }

    #[Override]
    protected function shouldMarkPropertyAsRead(ReflectionProperty $property): ?VirtualUsageData
    {
        $class = $property->getDeclaringClass();
        $isShown = $class->isSubclassOf('Orbel\Application\View')
            || $class->isSubclassOf('Orbel\Domain\ValueObject')
            || self::isEvent($class->getName());

        return $property->isPublic() && $isShown
            ? VirtualUsageData::withNote('The core shows, stores or sends it.')
            : null;
    }
}
