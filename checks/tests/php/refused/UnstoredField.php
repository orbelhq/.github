<?php

// Refused: Property Accepted\UnstoredField::$draft is never read

declare(strict_types=1);

namespace Accepted;

use Orbel\Domain\AggregateRoot;

final class UnstoredField extends AggregateRoot
{
    /** The core only stores what the constructor receives. */
    public string $draft = '';

    private function __construct(public readonly string $place) {}

    public static function abidjan(): self
    {
        $field = new self('Abidjan');
        $field->draft = 'Bouaké';

        return $field;
    }
}

echo UnstoredField::abidjan()->place;
