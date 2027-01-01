<?php

declare(strict_types=1);

namespace App\Visitors\Domain;

final readonly class Visitor
{
    public function __construct(public string $name) {}
}
