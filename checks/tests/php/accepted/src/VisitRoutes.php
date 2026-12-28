<?php

declare(strict_types=1);

use Accepted\LongVisit;
use Accepted\ShortVisit;
use Accepted\VisitQueries;
use Orbel\Kernel\Routing\Route;

Route::get('/v1/visits/next', VisitQueries::class, 'nextVisit');
Route::get('/v1/visits/short', ShortVisit::class)->feature('short-visits', otherwise: LongVisit::class);
