<?php

namespace App\Patterns\Behavioral\Command;

class Pizza implements PizzaInterface
{
    private array $ingredients = [];

    public function addIngredient(string $ingredient): void
    {
        $this->ingredients[] = $ingredient;
    }

    public function removeIngredient(string $ingredient): void
    {
        $key = array_search($ingredient, $this->ingredients);
        if ($key !== false) {
            array_splice($this->ingredients, $key, 1);
        }

    }

    public function getIngredients(): array
    {
        return $this->ingredients;
    }
}



