<?php

// Refused: Unused Accepted\UnheardMethod::forgotten

declare(strict_types=1);

namespace Accepted;

use Orbel\Jobs\Listen;

final readonly class UnheardMethod
{
    public function run(): string
    {
        return 'A listener names this action.';
    }

    public function forgotten(): string
    {
        return 'No listener runs this one.';
    }
}

Listen::to('VisitPlanned', UnheardMethod::class);
