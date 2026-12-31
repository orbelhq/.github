<?php

// Refused: Unused Accepted\Domain\UnfilledValue::__construct

declare(strict_types=1);

namespace Accepted\Domain;

use Orbel\Domain\ValueObject;

final readonly class UnfilledValue extends ValueObject
{
    /** No input, no view and no aggregate holds it. */
    public function __construct(public string $place) {}
}
