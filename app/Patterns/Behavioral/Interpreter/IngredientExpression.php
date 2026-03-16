<?php

namespace App\Patterns\Behavioral\Interpreter;

use App\Patterns\Behavioral\Command\AddCustomIngredientCommand;

readonly class IngredientExpression implements Expression
{
    public function __construct(private string $ingredient) {}

    public function interpret(RecipeContext $context): void
    {
        if ($context->hasIngredient($this->ingredient)) {
            throw new \RuntimeException("Інгредієнт {$this->ingredient} вже доданий");
        }

        $context->maker->addCommand(
            new AddCustomIngredientCommand($context->pizza, $this->ingredient)
        );
        $context->addIngredient($this->ingredient);
    }
}
