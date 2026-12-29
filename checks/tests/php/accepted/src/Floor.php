<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Domain\ValueObject;

final readonly class Floor extends ValueObject
{
    public function __construct(public int $value) {}
}
