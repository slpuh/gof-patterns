<?php

namespace App\Patterns\Behavioral\Interpreter;

readonly class ToppingsExpression implements Expression
{
    private const MAX_TOPPINGS = 10;

    /** @param IngredientExpression[] $ingredients */
    public function __construct(private array $ingredients) {}

    public function interpret(RecipeContext $context): void
    {
        $this->checkMaxToppings();

        foreach ($this->ingredients as $ingredient) {
            $ingredient->interpret($context);
        }
    }

    private function checkMaxToppings(): void
    {
        if (count($this->ingredients) > self::MAX_TOPPINGS) {
            throw new \RuntimeException(
                "Максимальна кількість топпінгів: " . self::MAX_TOPPINGS
            );
        }
    }
}
