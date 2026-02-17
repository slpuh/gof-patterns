<?php

namespace App\Patterns\Structural\Decorator;

class PizzaDecorator implements Pizza
{
    public function __construct(
        protected Pizza $pizza
    ) {}

    public function price(): float
    {
        return $this->pizza->price();
    }

    public function description(): string
    {
        return $this->pizza->description();
    }

    public function getIngredients(): array
    {
        return $this->pizza->getIngredients();
    }
}