<?php

namespace App\Patterns\Behavioral\Interpreter;

use App\Patterns\Behavioral\Command\Pizza;
use App\Patterns\Behavioral\Command\PizzaMaker;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Interpreter Pattern Demo ===\n";

        $recipe = "Томатний соус, Моцарела, Салямі, Бекон, Гриби, Креветки";
        $output[] = "Рецепт: \"$recipe\"";

        $pizza = new Pizza();
        $maker = new PizzaMaker();
        $context = new RecipeContext($pizza, $maker);

        $parser = new CommaSeparatedRecipeParser();
        $expressions = $parser->parse($recipe);

        foreach ($expressions as $expression) {
            $expression->interpret($context);
        }

        $output[] = "Піца: " . implode(', ', $pizza->getIngredients());

        $output[] = "Скасовуємо останній інгредієнт";
        $maker->undo();

        $output[] = "Після undo: " . implode(', ', $pizza->getIngredients());

        $output[] = str_repeat('-', 40);

        return $output;
    }
}