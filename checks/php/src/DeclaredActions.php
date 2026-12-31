<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Type\ObjectType;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/**
 * The core runs the methods that a route, a feature flag, a listener, a schedule or a webhook names.
 * It builds what they receive, except an event, which the project announces.
 */
final class DeclaredActions implements MemberUsageProvider
{
    private const string ROUTE = 'Orbel\Routing\Route';

    private const string LISTENER = 'Orbel\Jobs\Listen';

    private const string SCHEDULE = 'Orbel\Jobs\Schedule';

    private const string WEBHOOK = 'Orbel\Webhooks\Webhook';

    public function __construct(private readonly ClassesInside $classes) {}

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        if (!$node instanceof StaticCall && !$node instanceof MethodCall) {
            return [];
        }

        $place = self::placeOfTheClass($node, $scope);

        return $place === null ? [] : $this->usages($node, $place, $scope);
    }

    /** @return list<ClassMethodUsage> */
    private function usages(MethodCall|StaticCall $node, int $place, Scope $scope): array
    {
        $method = ConstantTexts::of($node, $place + 1, $scope)[0] ?? 'run';
        $actions = ConstantTexts::of($node, $place, $scope);
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core runs it.'));

        $use = static fn(string $class, string $name): ClassMethodUsage => new ClassMethodUsage(
            $origin,
            new ClassMethodRef($class, $name, possibleDescendant: $name !== '__construct'),
        );
        $received = self::isListener($node, $scope)
            ? []
            : array_merge(...array_map(fn(string $action) => $this->classes->receivedBy($action, $method), $actions));

        return [
            ...array_map(static fn(string $action): ClassMethodUsage => $use($action, $method), $actions),
            ...array_map(static fn(string $class): ClassMethodUsage => $use($class, '__construct'), $received),
        ];
    }

    private static function isListener(MethodCall|StaticCall $call, Scope $scope): bool
    {
        return $call instanceof StaticCall
            && $call->class instanceof Name
            && $scope->resolveName($call->class) === self::LISTENER;
    }

    /** @return ?int which argument names a class, `null` when the call declares nothing */
    private static function placeOfTheClass(MethodCall|StaticCall $call, Scope $scope): ?int
    {
        if ($call instanceof MethodCall) {
            $type = $scope->getType($call->var);
            $isOn = static fn(string $class): bool => new ObjectType($class)->isSuperTypeOf($type)->yes();

            return match (true) {
                $isOn(self::ROUTE), $isOn(self::WEBHOOK) => 1,
                $isOn(self::SCHEDULE) => 0,
                default => null,
            };
        }

        $declarations = [self::ROUTE, self::LISTENER, self::SCHEDULE];
        $isOne = $call->class instanceof Name
            && in_array($scope->resolveName($call->class), $declarations, true);

        return $isOne ? 1 : null;
    }
}
