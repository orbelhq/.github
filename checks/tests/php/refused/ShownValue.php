<?php

// Refused: Unused Accepted\ShownValue::__construct

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Agency;
use Accepted\Domain\Stay;
use Orbel\Application\View;
use Orbel\Domain\ListOf;
use Orbel\Domain\ValueObject;

final readonly class ShownValue extends ValueObject
{
    /** A view shows the values that the aggregate has, and builds none. */
    public function __construct(public string $place) {}
}

final readonly class ShownValuesView extends View
{
    /** @param list<ShownValue> $nights */
    public function __construct(#[ListOf(ShownValue::class)] public array $nights) {}
}

echo count(ShownValuesView::of(Stay::book([], Agency::filled('Baobab')))->nights);
