<?php

declare(strict_types=1);

namespace Accepted;

// Refused: ext-curl
final class Undeclared
{
    public function open(): bool
    {
        return curl_init() !== false;
    }
}
