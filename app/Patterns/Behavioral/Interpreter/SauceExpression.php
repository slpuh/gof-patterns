<?php

namespace App\Patterns\Behavioral\Interpreter;

readonly class SauceExpression implements Expression
{
    public function __construct(private IngredientExpression $ingredient) {}

    public function interpret(RecipeContext $context): void
    {
        $this->checkExistsSauce($context->hasSauce());

        $this->ingredient->interpret($context);
        $context->markSauceAdded();
    }

    private function checkExistsSauce(bool $hasSauce): void
    {
        if ($hasSauce) {
            throw new \RuntimeException('Піца вже має соус');
        }
    }
}
