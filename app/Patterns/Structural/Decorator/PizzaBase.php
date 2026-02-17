<?php

namespace App\Patterns\Structural\Decorator;

class PizzaBase implements Pizza
{
    public function price(): float
    {
        return 99.99;
    }

    public function description(): string
    {
        return 'Основа для піци';
    }

    public function getIngredients(): array
    {
        return ['тісто', 'томатний соус'];
    }
}
