<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Street;

final readonly class WelcomeVisitor
{
    public function run(Street $city): string
    {
        return "Welcome to {$city->name}.";
    }
}
