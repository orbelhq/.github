<?php

declare(strict_types=1);

namespace Accepted;

use Orbel\Domain\ListOf;

final class BookStayInput
{
    /** @var list<Night> */
    #[ListOf(Night::class)]
    public array $nights;
}
