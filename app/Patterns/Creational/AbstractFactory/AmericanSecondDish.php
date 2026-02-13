<?php

namespace App\Patterns\Creational\AbstractFactory;

class AmericanSecondDish implements SecondDishInterface
{

    public function createMainCourse(): string
    {
        return 'Стейк';
    }
}