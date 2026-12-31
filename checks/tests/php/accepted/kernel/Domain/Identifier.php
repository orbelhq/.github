<?php

declare(strict_types=1);

namespace Orbel\Domain;

/** Stands for the class of the core that has this name. */
abstract readonly class Identifier
{
    final public function __construct(public string $value) {}
}
