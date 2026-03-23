<?php

namespace App\Patterns\Behavioral\Interpreter;

use App\Patterns\Behavioral\Command\PizzaInterface;
use App\Patterns\Behavioral\Command\PizzaMaker;

class RecipeContext
{
    private bool $sauceAdded = false;
    private array $addedIngredients = [];

    public function __construct(
        public readonly PizzaInterface $pizza,
        public readonly PizzaMaker $maker
    ) {}

    public function hasSauce(): bool
    {
        return $this->sauceAdded;
    }

    public function markSauceAdded(): void
    {
        $this->sauceAdded = true;
    }

    public function hasIngredient(string $name): bool
    {
        return in_array($name, $this->addedIngredients);
    }

    public function addIngredient(string $name): void
    {
        $this->addedIngredients[] = $name;
    }
}
