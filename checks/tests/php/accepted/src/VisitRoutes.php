<?php

declare(strict_types=1);

use Accepted\Application\ReadNextVisit;
use Accepted\BookStay;
use Accepted\LongVisit;
use Accepted\OrderMeal;
use Accepted\RoomQueries;
use Accepted\ShortVisit;
use Accepted\StayQueries;
use Accepted\VisitQueries;
use Orbel\Routing\Route;

Route::get('/v1/visits/next', VisitQueries::class, 'nextVisit');
Route::get('/v1/visits/short', ShortVisit::class)->feature('short-visits', otherwise: LongVisit::class);
Route::get('/v1/rooms/free', RoomQueries::class, 'freeRoom');
Route::get('/v1/visits/first', ReadNextVisit::class);
Route::get('/v1/stays/booked', BookStay::class);
Route::get('/v1/stays/{city}', StayQueries::class, 'city');
Route::get('/v1/meals/ordered', OrderMeal::class);
