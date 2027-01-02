<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Drink;

final readonly class OrderMeal
{
    public function run(OrderMealInput $input): string
    {
        $drinks = array_map(static fn(Drink $drink): string => $drink->value, $input->drinks);

        return "{$input->meal->value}, {$input->table->place->value}: " . implode(', ', $drinks);
    }
}
