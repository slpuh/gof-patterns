<?php

namespace App\Patterns\Creational\FactoryMethod;

class PizzaOven extends Oven
{
    public function __construct()
    {
        $this->temperature = 250;
        $this->time = 15;
    }

    protected function createDish(string $parameter): DishInterface
    {
        return new Pizza($parameter);
    }
}