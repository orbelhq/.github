<?php

declare(strict_types=1);

namespace Accepted;

/** Only carries data, so its constructor names as many fields as it has. */
final readonly class Parcel
{
    public function __construct(
        public string $recipient,
        public string $street,
        public string $city,
        public string $country,
        public int $grams,
        public int $width,
        public int $height,
        public int $depth,
    ) {}
}
