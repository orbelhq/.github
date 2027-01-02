<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\TrinaryLogic;
use PHPStan\Type\ObjectType;
use ShipMonk\PHPStan\DeadCode\Graph\ClassConstantRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassConstantUsage;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/**
 * The core runs the methods that a route, a feature flag, a listener, a schedule or a webhook names.
 * It builds what they receive, and the caller can send each case of an enum.
 */
final class DeclaredActions implements MemberUsageProvider
{
    private const string ROUTE = 'Orbel\Routing\Route';

    private const string LISTENER = 'Orbel\Jobs\Listen';

    private const string SCHEDULE = 'Orbel\Jobs\Schedule';

    private const string WEBHOOK = 'Orbel\Http\Webhooks\Webhook';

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

    /** @return list<ClassConstantUsage|ClassMethodUsage> */
    private function usages(MethodCall|StaticCall $node, int $place, Scope $scope): array
    {
        $method = ConstantTexts::of($node, $place + 1, $scope)[0] ?? 'run';
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core runs it.'));
        $usages = [];

        foreach (ConstantTexts::of($node, $place, $scope) as $action) {
            $run = new ClassMethodUsage($origin, new ClassMethodRef($action, $method, possibleDescendant: true));
            $received = array_map(
                fn(string $class): ClassConstantUsage|ClassMethodUsage => $this->received($class, $origin),
                $this->classes->receivedBy($action, $method),
            );
            $usages = [...$usages, $run, ...$received];
        }

        return $usages;
    }

    private function received(string $class, UsageOrigin $origin): ClassConstantUsage|ClassMethodUsage
    {
        return $this->classes->isEnum($class)
            ? new ClassConstantUsage($origin, new ClassConstantRef($class, null, false, TrinaryLogic::createYes()))
            : new ClassMethodUsage($origin, new ClassMethodRef($class, '__construct', possibleDescendant: false));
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
