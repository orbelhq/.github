<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Type\ObjectType;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core builds what it reads: a request, the rows of a database, the answer of a service, a view. */
final readonly class FilledClasses implements MemberUsageProvider
{
    /** Their first argument is the class to build. */
    private const array READERS = [
        'Orbel\Cache\RememberedQuery' => ['get', 'list', 'page'],
        'Orbel\Http\Client\HttpResponse' => ['read', 'readlist'],
        'Orbel\Persistence\Database' => ['get'],
        'Orbel\Persistence\PageReader' => ['of'],
        'Orbel\Persistence\Reads' => ['get', 'list'],
    ];

    private const string ROUTE = 'Orbel\Routing\Route';

    private const string VIEW = 'Orbel\Application\View';

    public function __construct(private ClassesInside $classes) {}

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        $filled = match (true) {
            $node instanceof InClassNode => $this->input($node->getClassReflection()->getName()),
            $node instanceof MethodCall => $this->read($node, $scope),
            $node instanceof StaticCall && $node->class instanceof Name => $this->named($node, $node->class, $scope),
            default => [],
        };
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core fills it.'));

        return array_map(
            static fn(string $class): ClassMethodUsage => new ClassMethodUsage(
                $origin,
                new ClassMethodRef($class, '__construct', possibleDescendant: false),
            ),
            $filled,
        );
    }

    /** @return list<string> */
    private function input(string $class): array
    {
        return str_ends_with($class, 'Input') ? $this->classes->withItsValues($class) : [];
    }

    /** @return list<string> */
    private function read(MethodCall $call, Scope $scope): array
    {
        $type = $scope->getType($call->var);
        $method = self::methodOf($call);
        $isReader = array_any(
            self::READERS,
            static fn(array $methods, string $reader): bool => in_array($method, $methods, true)
                && new ObjectType($reader)->isSuperTypeOf($type)->yes(),
        );

        return $isReader
            ? array_merge(...array_map($this->classes->withItsValues(...), ConstantTexts::of($call, 0, $scope)))
            : [];
    }

    /** @return list<string> the values of an address, or a view that shows an aggregate and its lists */
    private function named(StaticCall $call, Name $name, Scope $scope): array
    {
        $class = $scope->resolveName($name);

        if ($class === self::ROUTE) {
            $method = ConstantTexts::of($call, 2, $scope)[0] ?? 'run';
            $receivedBy = fn(string $action): array => $this->classes->receivedBy($action, $method);

            return array_merge(...array_map($receivedBy, ConstantTexts::of($call, 1, $scope)));
        }

        $isView = self::methodOf($call) === 'of'
            && new ObjectType(self::VIEW)->isSuperTypeOf(new ObjectType($class))->yes();

        return $isView ? $this->classes->withItsLists($class) : [];
    }

    private static function methodOf(MethodCall|StaticCall $call): string
    {
        return $call->name instanceof Identifier ? $call->name->toLowerString() : '';
    }
}
