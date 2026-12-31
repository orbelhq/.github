<?php

declare(strict_types=1);

namespace Accepted\Domain;

final readonly class Guest
{
    public function __construct(private GuestId $id, private string $name) {}
}
