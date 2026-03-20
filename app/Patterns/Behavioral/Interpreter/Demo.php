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

        $recipeString = "Томатний соус, Моцарела, Салямі, Бекон, Гриби, Креветки";
        $output[] = "Рецепт: \"$recipeString\"";

        $pizza = new Pizza();
        $maker = new PizzaMaker();
        $context = new RecipeContext($pizza, $maker);

        $parser = new CommaSeparatedRecipeParser();
        $recipe = $parser->parse($recipeString);

        $recipe->interpret($context);

        $output[] = "Піца: " . implode(', ', $pizza->getIngredients());

        $output[] = "Скасовуємо останній інгредієнт";
        $maker->undo();

        $output[] = "Після undo: " . implode(', ', $pizza->getIngredients());

        $output[] = str_repeat('-', 40);

        $output[] = "\nВалідація:";

        try {
            $parser->parse('');
        } catch (\InvalidArgumentException $e) {
            $output[] = "- Порожній рецепт: " . $e->getMessage();
        }

        try {
            $parser->parse('Моцарела, 123, Бекон');
        } catch (\InvalidArgumentException $e) {
            $output[] = "- Невалідний інгредієнт: " . $e->getMessage();
        }

        try {
            $sauceRecipe = $parser->parse('Томатний соус, Вершковий соус');
            $sauceRecipe->interpret(new RecipeContext(new Pizza(), new PizzaMaker()));
        } catch (\RuntimeException $e) {
            $output[] = "- Наявність соусу: " . $e->getMessage();
        }

        try {
            $doubleRecipe = $parser->parse('Салямі, Салямі');
            $doubleRecipe->interpret(new RecipeContext(new Pizza(), new PizzaMaker()));
        } catch (\RuntimeException $e) {
            $output[] = "- Дублювання інгредієнту: " . $e->getMessage();
        }

        return $output;
    }
}