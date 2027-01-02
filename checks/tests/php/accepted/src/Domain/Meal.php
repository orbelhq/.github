<?php

declare(strict_types=1);

namespace Accepted\Domain;

enum Meal: string
{
    case Breakfast = 'breakfast';
    case Dinner = 'dinner';
}
