<?php

// Refused: Property Accepted\Domain\UnlistedGuest::$name is never read

declare(strict_types=1);

namespace Accepted\Domain;

final readonly class UnlistedGuest
{
    /** No aggregate has a list of it. */
    public function __construct(private string $name, public string $phone) {}
}

echo new UnlistedGuest('Awa', '01')->phone;
