<?php

declare(strict_types=1);

namespace Accepted;

interface RoomQueries
{
    public function freeRoom(): RoomView;
}
