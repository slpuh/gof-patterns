<?php

namespace App\Patterns\Structural\Decorator;

class CheeseDecorator extends PizzaDecorator
{
    public function price(): float
    {
        return $this->pizza->price() + 59.99;
    }

    public function description(): string
    {
        return $this->pizza->description() . ' + сир';
    }

    public function getIngredients(): array
    {
        return array_merge($this->pizza->getIngredients(), ['моцарела', 'фета', 'пармезан']);
    }
}