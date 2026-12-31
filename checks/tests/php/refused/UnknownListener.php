<?php

// Refused: Class Accepted\ForgottenListener not found

declare(strict_types=1);

namespace Accepted;

use Orbel\Jobs\Listen;

final readonly class UnknownListener
{
    public function run(): string
    {
        return 'Another class listens to the same event.';
    }
}

Listen::to('VisitPlanned', UnknownListener::class);
Listen::to('VisitPlanned', ForgottenListener::class);
