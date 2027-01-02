<?php

declare(strict_types=1);

namespace Accepted\Domain;

enum Place: string
{
    case Garden = 'garden';
    case Inside = 'inside';
}
