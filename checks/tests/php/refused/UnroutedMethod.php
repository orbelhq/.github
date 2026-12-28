<?php

// Refused: Unused Accepted\UnroutedMethod::forgotten

declare(strict_types=1);

namespace Accepted;

use Orbel\Kernel\Routing\Route;

final readonly class UnroutedMethod
{
    public function shown(): string
    {
        return 'A route names this method.';
    }

    public function forgotten(): string
    {
        return 'No route names this one.';
    }
}

Route::get('/v1/unrouted', UnroutedMethod::class, 'shown');
