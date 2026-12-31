<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Agency;
use Accepted\Domain\Night;
use Orbel\Domain\ListOf;

final class BookStayInput
{
    public Agency $agency;

    /** @var list<Night> */
    #[ListOf(Night::class)]
    public array $nights;
}
