<?php

declare(strict_types=1);

namespace Accepted;

use Override;

final readonly class SqlRoomQueries implements RoomQueries
{
    #[Override]
    public function freeRoom(): RoomView
    {
        return new RoomView(new Floor(2), 'Baobab', 12, 1, 2, 3, isOpen: true, isQuiet: false);
    }
}
