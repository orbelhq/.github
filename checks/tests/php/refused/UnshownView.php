<?php

// Refused: Property Accepted\UnshownView::$place is never read

declare(strict_types=1);

namespace Accepted;

final readonly class UnshownView
{
    public function __construct(public string $place) {}

    public static function abidjan(): self
    {
        return new self('Abidjan');
    }
}

echo UnshownView::abidjan()::class;
