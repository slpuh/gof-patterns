<?php

namespace App\Patterns\Behavioral\Command;

interface PizzaInterface
{
    public function addIngredient(string $ingredient): void;
    public function removeIngredient(string $ingredient): void;
    public function getIngredients(): array;
}

