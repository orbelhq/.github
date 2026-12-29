<?php

declare(strict_types=1);

namespace Orbel\Checks;

use PhpParser\Node;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use ReflectionMethod;

/** @implements Rule<Node> */
final class ParameterLimit implements Rule
{
    private const int FUNCTION_LIMIT = 3;

    private const int CREATION_LIMIT = 7;

    private const string VIEW = 'Orbel\Application\View';

    public function getNodeType(): string
    {
        return Node::class;
    }

    /** @return list<IdentifierRuleError> */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof InClassMethodNode) {
            return self::check($node->getOriginalNode(), self::methodLimit($node));
        }

        // PHPStan gives each method again as an InClassMethodNode, which knows its class.
        if (!$node instanceof FunctionLike || $node instanceof ClassMethod) {
            return [];
        }

        return self::check($node, self::FUNCTION_LIMIT);
    }

    private static function methodLimit(InClassMethodNode $node): int
    {
        $method = $node->getOriginalNode();
        $class = $node->getClassReflection();

        if (self::onlyCarriesData($method, $class)) {
            return PHP_INT_MAX;
        }

        return self::creates($node) ? self::CREATION_LIMIT : self::FUNCTION_LIMIT;
    }

    private static function onlyCarriesData(ClassMethod $method, ClassReflection $class): bool
    {
        $own = array_filter(
            $class->getNativeReflection()->getMethods(),
            static fn(ReflectionMethod $one): bool => $one->getDeclaringClass()->getName() !== self::VIEW,
        );

        return $method->name->toLowerString() === '__construct' && $method->stmts === [] && count($own) === 1;
    }

    private static function creates(InClassMethodNode $node): bool
    {
        $method = $node->getOriginalNode();

        if ($method->name->toLowerString() === '__construct') {
            return true;
        }

        $returned = $node->getMethodReflection()->getReturnType()->getObjectClassNames();

        return $method->isStatic() && $returned === [$node->getClassReflection()->getName()];
    }

    /** @return list<IdentifierRuleError> */
    private static function check(FunctionLike $function, int $limit): array
    {
        $count = count($function->getParams());

        if ($count <= $limit) {
            return [];
        }

        $message = "This function has {$count} parameters, and the limit is {$limit}.";

        return [
            RuleErrorBuilder::message($message)
                ->identifier('orbel.parameters')
                ->tip(
                    'Name the value that groups those that go together, or split the function by responsibility. '
                    . 'Never hide them in an array.',
                )
                ->line($function->getStartLine())
                ->build(),
        ];
    }
}
