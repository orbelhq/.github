<?php

declare(strict_types=1);

namespace Accepted;

// Refused: undefined method
final class InventedMethod
{
    public function run(): string
    {
        return (new Price(1, 'EUR'))->format();
    }
}
