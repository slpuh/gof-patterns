<?php

namespace App\Patterns\Creational\FactoryMethod;

class CakeOven extends Oven
{
    public function __construct()
    {
        $this->temperature = 180;
        $this->time = 30;
    }

    protected function createDish(string $parameter): DishInterface
    {
        return new Cake($parameter);
    }
}