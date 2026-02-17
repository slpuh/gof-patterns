<?php

namespace App\Patterns\Structural\Decorator;

class MushroomsDecorator extends PizzaDecorator
{
    public function price(): float
    {
        return $this->pizza->price() + 49.99;
    }

    public function description(): string
    {
        return $this->pizza->description() . ' + гриби';
    }

    public function getIngredients(): array
    {
        return array_merge($this->pizza->getIngredients(), ['печериці']);
    }
}