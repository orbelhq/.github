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
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\Constant\ConstantStringType;
use PHPStan\Type\ObjectType;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionProperty;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassMethodUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core builds what it reads or shows, with the values inside: rows, the answer of a service, an input, a view. */
final class FilledClasses implements MemberUsageProvider
{
    /** Their first argument is the class to build. */
    private const array READERS = [
        'Orbel\Cache\RememberedQuery' => ['get', 'list', 'page'],
        'Orbel\Http\Client\HttpResponse' => ['read', 'readlist'],
        'Orbel\Persistence\Database' => ['get'],
        'Orbel\Persistence\PageReader' => ['of'],
        'Orbel\Persistence\Reads' => ['get', 'list', 'page'],
    ];

    private const string VIEW = 'Orbel\Application\View';

    private const string LIST_OF = 'Orbel\Domain\ListOf';

    public function __construct(private readonly ReflectionProvider $reflection) {}

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        $filled = [];

        foreach (self::classesToFill($node, $scope) as $class) {
            $filled = $this->withTheValuesInside($class, $filled);
        }

        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core fills it.'));

        return array_map(
            static fn(string $class): ClassMethodUsage => new ClassMethodUsage(
                $origin,
                new ClassMethodRef($class, '__construct', possibleDescendant: false),
            ),
            array_keys($filled),
        );
    }

    /** @return list<string> */
    private static function classesToFill(Node $node, Scope $scope): array
    {
        return match (true) {
            $node instanceof InClassNode => self::input($node),
            $node instanceof StaticCall => self::viewOfAnAggregate($node, $scope),
            $node instanceof MethodCall && self::isReader($node, $scope) => self::classRead($node, $scope),
            default => [],
        };
    }

    /** @return list<string> */
    private static function input(InClassNode $node): array
    {
        $class = $node->getClassReflection()->getName();

        return str_ends_with($class, 'Input') ? [$class] : [];
    }

    /** @return list<string> the class of `OrderView::of($order)` */
    private static function viewOfAnAggregate(StaticCall $call, Scope $scope): array
    {
        if (!$call->class instanceof Name || !$call->name instanceof Identifier || $call->name->toLowerString() !== 'of') {
            return [];
        }

        $class = $scope->resolveName($call->class);

        return new ObjectType(self::VIEW)->isSuperTypeOf(new ObjectType($class))->yes() ? [$class] : [];
    }

    /** @return list<string> */
    private static function classRead(MethodCall $call, Scope $scope): array
    {
        $argument = $call->getArgs()[0] ?? null;

        return $argument === null ? [] : array_map(
            static fn(ConstantStringType $type): string => $type->getValue(),
            $scope->getType($argument->value)->getConstantStrings(),
        );
    }

    private static function isReader(MethodCall $call, Scope $scope): bool
    {
        $type = $scope->getType($call->var);
        $method = $call->name instanceof Identifier ? $call->name->toLowerString() : '';

        return array_any(
            self::READERS,
            static fn(array $methods, string $reader): bool => in_array($method, $methods, true)
                && new ObjectType($reader)->isSuperTypeOf($type)->yes(),
        );
    }

    /**
     * @param array<string, true> $filled
     * @return array<string, true>
     */
    private function withTheValuesInside(string $class, array $filled): array
    {
        if (isset($filled[$class]) || !$this->isOfTheProject($class)) {
            return $filled;
        }

        $filled[$class] = true;
        $native = $this->reflection->getClass($class)->getNativeReflection();
        $fields = $native->getConstructor()?->getParameters() ?? $native->getProperties(ReflectionProperty::IS_PUBLIC);

        foreach ($fields as $field) {
            $filled = $this->withTheValuesInside(self::typeOf($field), $filled);
        }

        return $filled;
    }

    private function isOfTheProject(string $class): bool
    {
        return $this->reflection->hasClass($class)
            && !$this->reflection->getClass($class)->isBuiltin()
            && !$this->reflection->getClass($class)->isEnum();
    }

    private static function typeOf(ReflectionParameter|ReflectionProperty $field): string
    {
        $list = $field->getAttributes(self::LIST_OF)[0] ?? null;
        $type = $field->getType();

        return match (true) {
            $list !== null => (string) array_first($list->getArguments()),
            $type instanceof ReflectionNamedType => $type->getName(),
            default => '',
        };
    }
}
