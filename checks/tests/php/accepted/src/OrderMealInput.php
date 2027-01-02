<?php

declare(strict_types=1);

namespace Accepted;

use Accepted\Domain\Drink;
use Accepted\Domain\Meal;
use Accepted\Domain\Table;
use Orbel\Domain\ListOf;

final class OrderMealInput
{
    public Meal $meal;

    /** @var list<Drink> */
    #[ListOf(Drink::class)]
    public array $drinks;

    public Table $table;
}
