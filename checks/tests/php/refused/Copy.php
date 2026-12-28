<?php

declare(strict_types=1);

namespace Accepted;

// Refused: duplicated lines

use InvalidArgumentException;

final readonly class Copy
{
    public function __construct(public int $amount, public string $currency)
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('A price is never negative.');
        }
    }

    /** @param list<self> $prices */
    public static function total(array $prices, string $currency): self
    {
        $amount = 0;

        foreach ($prices as $price) {
            $amount += $price->in($currency);
        }

        return new self($amount, $currency);
    }

    private function in(string $currency): int
    {
        if ($this->currency !== $currency) {
            throw new InvalidArgumentException('Two currencies are never added.');
        }

        return $this->cents;
    }
}
