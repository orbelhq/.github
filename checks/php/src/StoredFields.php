<?php

declare(strict_types=1);

namespace Orbel\Checks;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedPropertyReflection;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Properties\ReadWritePropertiesExtension;
use ReflectionParameter;
use ShipMonk\PHPStan\DeadCode\Enum\AccessType;
use ShipMonk\PHPStan\DeadCode\Graph\ClassPropertyRef;
use ShipMonk\PHPStan\DeadCode\Graph\ClassPropertyUsage;
use ShipMonk\PHPStan\DeadCode\Graph\UsageOrigin;
use ShipMonk\PHPStan\DeadCode\Provider\MemberUsageProvider;
use ShipMonk\PHPStan\DeadCode\Provider\VirtualUsageData;

/** The core stores each field that the constructor of an aggregate, of an item of its lists or of a value receives. */
final readonly class StoredFields implements MemberUsageProvider, ReadWritePropertiesExtension
{
    private const string AGGREGATE = 'Orbel\Domain\AggregateRoot';

    private const string VALUE = 'Orbel\Domain\ValueObject';

    public function __construct(private ReflectionProvider $reflection, private ClassesInside $classes) {}

    #[Override]
    public function getUsages(Node $node, Scope $scope): array
    {
        return $node instanceof InClassNode
            ? array_merge(...array_map($this->fieldsOf(...), $this->storedWith($node->getClassReflection())))
            : [];
    }

    /** PHPStan does not know which class holds this one: the detector of dead code, which knows, refuses the field. */
    #[Override]
    public function isAlwaysRead(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        $class = $property->getDeclaringClass();

        $canBeStored = $class->is(self::AGGREGATE)
            || $class->is(self::VALUE)
            || str_contains($class->getName(), '\Domain\\');

        return $canBeStored && in_array($propertyName, self::received($class), true);
    }

    #[Override]
    public function isAlwaysWritten(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    #[Override]
    public function isInitialized(ExtendedPropertyReflection $property, string $propertyName): bool
    {
        return false;
    }

    /** @return list<string> */
    private function storedWith(ClassReflection $class): array
    {
        return match (true) {
            $class->is(self::AGGREGATE) => [$class->getName(), ...$this->classes->itemsOf($class)],
            $class->is(self::VALUE) => [$class->getName()],
            default => [],
        };
    }

    /** @return list<ClassPropertyUsage> */
    private function fieldsOf(string $class): array
    {
        $origin = UsageOrigin::createVirtual($this, VirtualUsageData::withNote('The core stores it.'));

        return array_map(
            static fn(string $field): ClassPropertyUsage => new ClassPropertyUsage(
                $origin,
                new ClassPropertyRef($class, $field, possibleDescendant: false),
                AccessType::READ,
            ),
            self::received($this->reflection->getClass($class)),
        );
    }

    /** @return list<string> */
    private static function received(ClassReflection $class): array
    {
        return array_map(
            static fn(ReflectionParameter $parameter): string => $parameter->getName(),
            $class->getNativeReflection()->getConstructor()?->getParameters() ?? [],
        );
    }
}
