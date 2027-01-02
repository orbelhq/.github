<?php

declare(strict_types=1);

namespace Accepted\Domain;

enum Drink: string
{
    case Water = 'water';
    case Coffee = 'coffee';
}
