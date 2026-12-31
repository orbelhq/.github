<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Town;

final readonly class ConfirmVisit
{
    public function run(Town $town): string
    {
        return "The visit in {$town->name} is confirmed.";
    }
}
