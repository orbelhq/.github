<?php

declare(strict_types=1);

namespace Accepted;

final readonly class ForgetVisit
{
    public function run(string $city): string
    {
        return "The visit in {$city} is forgotten.";
    }
}
