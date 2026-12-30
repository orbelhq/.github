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

/**
 * The core calls the methods that a route names: `Route::get('/v1/orders', OrderQueries::class, 'listOrders')`, or
 * `->feature('instant-refund', otherwise: RefundOrder::class)`. It also runs the action that a listener names:
 * `Listen::to('OrderPlaced', WriteReceipt::class)`.
 */
final class DeclaredActions implements MemberUsageProvider
{
    private const string ROUTE = 'Orbel\Routing\Route';

    private const string LISTENER = 'Orbel\Jobs\Listen';

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        if ((!$node instanceof StaticCall && !$node instanceof MethodCall) || !self::declares($node, $scope)) {
            return [];
        }

        $methods = self::texts($node, 2, $scope);
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core runs it.'));

        return array_map(
            static fn(string $class): ClassMethodUsage => new ClassMethodUsage(
                $origin,
                new ClassMethodRef($class, $methods[0] ?? 'run', possibleDescendant: true),
            ),
            self::texts($node, 1, $scope),
        );
    }

    private static function declares(MethodCall|StaticCall $call, Scope $scope): bool
    {
        if ($call instanceof MethodCall) {
            return new ObjectType(self::ROUTE)->isSuperTypeOf($scope->getType($call->var))->yes();
        }

        return $call->class instanceof Name
            && in_array($scope->resolveName($call->class), [self::ROUTE, self::LISTENER], true);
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
