<?php

declare(strict_types=1);

namespace Accepted\Domain;

use Orbel\Domain\ValueObject;

final readonly class Period extends ValueObject
{
    public function __construct(private string $firstDay) {}
}
