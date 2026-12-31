<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Domain\AggregateRoot;
use Orbel\Domain\ListOf;

final class Stay extends AggregateRoot
{
    /** @param list<Night> $nights */
    private function __construct(
        private readonly string $agent,
        #[ListOf(Night::class)]
        public readonly array $nights,
    ) {}

    public static function book(BookStayInput $input): self
    {
        return new self('website', $input->nights);
    }
}
