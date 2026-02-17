<?php

namespace App\Patterns\Structural\Decorator;

class BaconDecorator extends PizzaDecorator
{
    public function price(): float
    {
        return $this->pizza->price() + 49.99;
    }

    public function description(): string
    {
        return $this->pizza->description() . ' + бекон';
    }

    public function getIngredients(): array
    {
        return array_merge($this->pizza->getIngredients(), ['бекон', 'грудинка']);
    }
}