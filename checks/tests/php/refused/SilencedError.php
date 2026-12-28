<?php

declare(strict_types=1);

namespace Accepted;

// Refused: A hidden error comes back later
final class SilencedError
{
    public function read(string $path): string
    {
        return (string) @file_get_contents($path);
    }
}
