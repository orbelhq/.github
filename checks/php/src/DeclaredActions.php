<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Type\Constant\ConstantStringType;
use PHPStan\Type\ObjectType;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core runs the methods that a route, a feature flag, a listener or a schedule names. */
final class DeclaredActions implements MemberUsageProvider
{
    private const string ROUTE = 'Orbel\Routing\Route';

    private const string LISTENER = 'Orbel\Jobs\Listen';

    private const string SCHEDULE = 'Orbel\Jobs\Schedule';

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
        $methods = self::texts($node, $place + 1, $scope);
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core runs it.'));

        return array_map(
            static fn(string $class): ClassMethodUsage => new ClassMethodUsage(
                $origin,
                new ClassMethodRef($class, $methods[0] ?? 'run', possibleDescendant: true),
            ),
            self::texts($node, $place, $scope),
        );
    }

    /** @return ?int which argument names a class, `null` when the call declares nothing */
    private static function placeOfTheClass(MethodCall|StaticCall $call, Scope $scope): ?int
    {
        if ($call instanceof MethodCall) {
            $type = $scope->getType($call->var);

            return match (true) {
                new ObjectType(self::ROUTE)->isSuperTypeOf($type)->yes() => 1,
                new ObjectType(self::SCHEDULE)->isSuperTypeOf($type)->yes() => 0,
                default => null,
            };
        }

        $declarations = [self::ROUTE, self::LISTENER, self::SCHEDULE];
        $isOne = $call->class instanceof Name
            && in_array($scope->resolveName($call->class), $declarations, true);

        return $isOne ? 1 : null;
    }

    /** @return list<string> */
    private static function texts(MethodCall|StaticCall $call, int $place, Scope $scope): array
    {
        $argument = $call->getArgs()[$place] ?? null;

        return $argument === null ? [] : array_map(
            static fn(ConstantStringType $type): string => $type->getValue(),
            $scope->getType($argument->value)->getConstantStrings(),
        );
    }
}
