<?php

namespace App\Patterns\Behavioral\Command;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Command Pattern Demo ===\n";

        $pizza = new Pizza();
        $maker = new PizzaMaker();

        $maker->addCommand(new AddCheeseCommand($pizza));
        $maker->addCommand(new AddBaconCommand($pizza));
        $maker->addCommand(new AddAnanasCommand($pizza));

        $output[] = "Додані інгредієнти: " . implode(', ', $pizza->getIngredients());
        $output[] = "Вилучаємо останній інгредієнт";

        $maker->undo();

        $output[] = "Після undo (прибрали ананас): " . implode(', ', $pizza->getIngredients());

        $maker->addCommand(new AddMushroomsCommand($pizza));
        $maker->addCommand(new AddSeafoodCommand($pizza));

        $output[] = "Піца: " . implode(', ', $pizza->getIngredients());

        $output[] = str_repeat('-', 40);

        return $output;
    }
}
