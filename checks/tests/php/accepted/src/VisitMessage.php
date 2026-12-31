<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Notifications\Message;
use Override;

final readonly class VisitMessage implements Message
{
    public function __construct(#[Override] public ?string $to) {}
}
