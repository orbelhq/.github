<?php

// Refused: Property Accepted\Application\Events\MisplacedEvent::$city is never read

declare(strict_types=1);

namespace Accepted\Application\Events;

final readonly class MisplacedEvent
{
    public function __construct(public string $city) {}

    public static function inAbidjan(): self
    {
        return new self('Abidjan');
    }
}

echo MisplacedEvent::inAbidjan()::class;
