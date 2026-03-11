<?php

namespace App\Patterns\Behavioral\Command;

readonly class AddCustomIngredientCommand implements Command
{
    public function __construct(
        private PizzaInterface $pizza,
        private string $ingredient
    ) {}

    public function execute(): void
    {
        $this->pizza->addIngredient($this->ingredient);
    }

    public function undo(): void
    {
        $this->pizza->removeIngredient($this->ingredient);
    }
}