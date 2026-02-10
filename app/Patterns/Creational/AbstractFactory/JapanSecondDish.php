<?php

namespace App\Patterns\Creational\AbstractFactory;

class JapanSecondDish implements SecondDishInterface
{

    public function createMainCourse(): string
    {
        return 'Суши';
    }
}