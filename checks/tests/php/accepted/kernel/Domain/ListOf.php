<?php

declare(strict_types=1);

namespace Orbel\Domain;

use Attribute;

/** Stands for the class of the core that has this name. */
#[Attribute(Attribute::TARGET_PARAMETER | Attribute::TARGET_PROPERTY)]
final readonly class ListOf
{
    /** @param class-string $type */
    public function __construct(public string $type) {}
}
