<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use ReflectionMethod;
use ReflectionNamedType;
use ShipMonk\PHPStan\DeadCode\Provider\ReflectionBasedMemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core asks each channel of a notification for its message, then gives it to `send()` of a company. */
final class MessageMethods extends ReflectionBasedMemberUsageProvider
{
    private const string NOTIFICATION = 'Orbel\Notifications\Notification';

    private const string MESSAGE = 'Orbel\Notifications\Message';

    #[Override]
    protected function shouldMarkMethodAsUsed(ReflectionMethod $method): ?VirtualUsageData
    {
        $isChannel = $method->isPublic() && is_subclass_of($method->class, self::NOTIFICATION);

        return $isChannel || self::sendsAMessage($method)
            ? VirtualUsageData::withNote('The core sends the message.')
            : null;
    }

    private static function sendsAMessage(ReflectionMethod $method): bool
    {
        $type = ($method->getParameters()[0] ?? null)?->getType();

        return $method->getName() === 'send'
            && $type instanceof ReflectionNamedType
            && is_subclass_of($type->getName(), self::MESSAGE);
    }
}
