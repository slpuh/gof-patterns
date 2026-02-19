<?php

namespace App\Patterns\Structural\Decorator;

class SeafoodDecorator extends PizzaDecorator
{
    public function price(): float
    {
        return $this->pizza->price() + 109.99;
    }

    public function description(): string
    {
        return $this->pizza->description() . ' + морепродукти';
    }

    public function getIngredients(): array
    {
        return array_merge($this->pizza->getIngredients(), ['креветки', 'мідії', 'кальмари']);
    }
}