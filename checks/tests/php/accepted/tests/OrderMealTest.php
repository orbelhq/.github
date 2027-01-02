<?php

declare(strict_types=1);

namespace Accepted\Tests;

use Accepted\Domain\Drink;
use Accepted\Domain\Meal;
use Accepted\Domain\Place;
use Accepted\Domain\Table;
use Accepted\OrderMeal;
use Accepted\OrderMealInput;
use PHPUnit\Framework\TestCase;

final class OrderMealTest extends TestCase
{
    public function testAnActionReadsTheChoicesOfTheCaller(): void
    {
        $input = new OrderMealInput();
        $input->meal = Meal::Dinner;
        $input->drinks = [Drink::Water];
        $input->table = Table::filled(Place::Garden);

        self::assertSame('dinner, garden: water', new OrderMeal()->run($input));
    }
}
