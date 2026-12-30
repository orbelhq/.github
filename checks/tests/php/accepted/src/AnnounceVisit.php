<?php

declare(strict_types=1);

namespace Accepted;

final readonly class AnnounceVisit
{
    public function run(string $city): string
    {
        return "A visit is planned in {$city}.";
    }
}
