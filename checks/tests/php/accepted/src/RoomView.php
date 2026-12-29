<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Application\View;

final readonly class RoomView extends View
{
    public function __construct(
        public Floor $floor,
        public string $name,
        public int $seats,
        public int $doors,
        public int $windows,
        public int $screens,
        public bool $isOpen,
        public bool $isQuiet,
    ) {}
}
