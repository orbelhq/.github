<?php

declare(strict_types=1);

namespace Accepted;

final readonly class WeatherAnswer
{
    public function __construct(public int $degrees) {}
}
