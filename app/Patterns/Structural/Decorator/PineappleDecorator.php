<?php

namespace App\Patterns\Structural\Decorator;

class PineappleDecorator extends PizzaDecorator
{
    public function price(): float
    {
        return $this->pizza->price() + 89.99;
    }

    public function description(): string
    {
        return $this->pizza->description() . ' + ананаси';
    }

    public function getIngredients(): array
    {
        return array_merge($this->pizza->getIngredients(), ['ананаси']);
    }
}