<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Stay;

final readonly class BookStay
{
    public function run(BookStayInput $input): BookedStayView
    {
        return BookedStayView::of(Stay::book($input->nights, $input->agency));
    }
}
