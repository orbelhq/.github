<?php

declare(strict_types=1);

namespace Orbel\Checks;

use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Type\Constant\ConstantStringType;

/** The texts that an argument of a call can be, such as the name of a class. */
final readonly class ConstantTexts
{
    /** @return list<string> */
    public static function of(MethodCall|StaticCall $call, int $place, Scope $scope): array
    {
        $argument = $call->getArgs()[$place] ?? null;

        return $argument === null ? [] : array_map(
            static fn(ConstantStringType $type): string => $type->getValue(),
            $scope->getType($argument->value)->getConstantStrings(),
        );
    }
}
