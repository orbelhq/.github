<?php

declare(strict_types=1);

namespace Orbel\Persistence;

use Orbel\Application\View;
use ReflectionClass;

/** Stands for the class of the core that has this name. */
final readonly class Reads
{
    /** @param array<string, mixed> $row */
    public function __construct(private array $row) {}

    /**
     * @template T of View
     * @param class-string<T> $view
     * @return T
     */
    public function get(string $view): View
    {
        return new ReflectionClass($view)->newInstanceArgs($this->row);
    }
}
