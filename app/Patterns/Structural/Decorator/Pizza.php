<?php

namespace App\Patterns\Structural\Decorator;

interface Pizza
{
    public function price(): float;
    public function description(): string;
    public function getIngredients(): array;
}