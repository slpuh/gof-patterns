<?php

namespace App\Patterns\Creational\FactoryMethod;

class GooseOven extends Oven
{
    public function __construct()
    {
        $this->temperature = 180;
        $this->time = 60;
    }

    protected function createDish(string $parameter): DishInterface
    {
        return new Goose($parameter);
    }
}