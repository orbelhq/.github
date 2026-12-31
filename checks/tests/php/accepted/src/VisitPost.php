<?php

declare(strict_types=1);

namespace Accepted;

final class VisitPost
{
    /** @var list<?string> */
    public private(set) array $cities = [];

    public function send(VisitMessage $message): void
    {
        $this->cities[] = $message->to;
    }
}
