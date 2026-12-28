<?php

declare(strict_types=1);

namespace Accepted;

// Refused: has an uninitialized property $phone
final class BusyInput
{
    public string $phone;

    public function phone(): string
    {
        return $this->phone;
    }
}
