<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use ReflectionMethod;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core asks a notification that listens for its messages, and gives them to the company of each channel. */
final readonly class DeclaredChannels implements MemberUsageProvider
{
    private const string LISTENER = 'Orbel\Jobs\Listen';

    private const string CHANNEL = 'Orbel\Notifications\Channel';

    private const string NOTIFICATION = 'Orbel\Notifications\Notification';

    public function __construct(private ReflectionProvider $reflection) {}

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        if (!$node instanceof StaticCall || !$node->class instanceof Name) {
            return [];
        }

        return match ($scope->resolveName($node->class)) {
            self::LISTENER => array_merge(...array_map($this->messages(...), self::classes($node, $scope))),
            self::CHANNEL => array_map(fn(string $class) => $this->usage($class, 'send'), self::classes($node, $scope)),
            default => [],
        };
    }

    /** @return list<ClassMethodUsage> */
    private function messages(string $class): array
    {
        if (!$this->reflection->hasClass($class) || !$this->reflection->getClass($class)->is(self::NOTIFICATION)) {
            return [];
        }

        return array_map(
            fn(ReflectionMethod $method): ClassMethodUsage => $this->usage($class, $method->getName()),
            $this->reflection->getClass($class)->getNativeReflection()->getMethods(ReflectionMethod::IS_PUBLIC),
        );
    }

    private function usage(string $class, string $method): ClassMethodUsage
    {
        return new ClassMethodUsage(
            UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core sends the message.')),
            new ClassMethodRef($class, $method, possibleDescendant: false),
        );
    }

    /** @return list<string> */
    private static function classes(StaticCall $call, Scope $scope): array
    {
        return array_merge(...array_map(
            static fn(Node\Arg $argument): array => $scope->getType($argument->value)
                ->getClassStringObjectType()
                ->getObjectClassNames(),
            $call->getArgs(),
        ));
    }
}
