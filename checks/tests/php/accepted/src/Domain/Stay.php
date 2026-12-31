<?php

declare(strict_types=1);

namespace Accepted\Domain;

use Orbel\Domain\AggregateRoot;
use Orbel\Domain\ListOf;

final class Stay extends AggregateRoot
{
    /**
     * @param list<Night> $nights
     * @param list<Guest> $guests
     */
    private function __construct(
        private readonly string $agent,
        private readonly ?Period $period,
        #[ListOf(Night::class)]
        public readonly array $nights,
        #[ListOf(Guest::class)]
        private readonly array $guests,
    ) {}

    /** @param list<Night> $nights */
    public static function book(array $nights, Agency $agency): self
    {
        return new self($agency->name, null, $nights, [new Guest(new GuestId('1'), 'Awa')]);
    }
}
