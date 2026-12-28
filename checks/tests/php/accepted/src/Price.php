<?php

declare(strict_types=1);

namespace Accepted;

use InvalidArgumentException;

final readonly class Price
{
    public function __construct(public int $cents, public string $currency)
    {
        if ($cents < 0) {
            throw new InvalidArgumentException('A price is never negative.');
        }
    }

    /** @param list<self> $prices */
    public static function total(array $prices, string $currency): self
    {
        $cents = 0;

        foreach ($prices as $price) {
            $cents += $price->in($currency);
        }

        return new self($cents, $currency);
    }

    private function in(string $currency): int
    {
        if ($this->currency !== $currency) {
            throw new InvalidArgumentException('Two currencies are never added.');
        }

        return $this->cents;
    }
}
