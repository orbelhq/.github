<?php

declare(strict_types=1);

namespace Accepted\Domain;

use Orbel\Domain\ValueObject;

final readonly class Agency extends ValueObject
{
    public function __construct(public string $name) {}
}
