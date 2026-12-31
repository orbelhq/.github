<?php

// Refused: Unused Accepted\Application\UnthrownError::__construct

declare(strict_types=1);

namespace Accepted\Application;

use RuntimeException;

final class UnthrownError extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('This visit is already taken.');
    }
}
