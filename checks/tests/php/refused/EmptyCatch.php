<?php

declare(strict_types=1);

namespace Accepted;

// Refused: Empty CATCH
final class EmptyCatch
{
    public function run(callable $work): void
    {
        try {
            $work();
        } catch (\Throwable) {
        }
    }
}
