<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\City;
use Accepted\Domain\Stay;
use Orbel\Cache\RememberedQuery;
use Orbel\Http\Client\HttpResponse;
use Orbel\Persistence\Database;
use Orbel\Persistence\PageReader;
use Orbel\Persistence\Reads;

final readonly class StayQueries
{
    public function nextStay(Reads $reads): StayView
    {
        return $reads->get(StayView::class);
    }

    public function pastStays(PageReader $page): PastStayView
    {
        return $page->of(PastStayView::class);
    }

    public function count(RememberedQuery $remembered): StayCountView
    {
        return $remembered->get(StayCountView::class);
    }

    public function stored(Database $database): Stay
    {
        return $database->get(Stay::class);
    }

    public function weather(HttpResponse $response): int
    {
        return $response->read(WeatherAnswer::class)->degrees;
    }

    public function city(City $city): string
    {
        return $city->name;
    }
}
