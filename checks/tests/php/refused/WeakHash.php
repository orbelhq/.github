<?php

declare(strict_types=1);

namespace Accepted;

// Refused: md5() is forbidden
final class WeakHash
{
    public function key(string $text): string
    {
        return md5($text);
    }
}
