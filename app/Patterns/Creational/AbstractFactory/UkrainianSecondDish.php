<?php

namespace App\Patterns\Creational\AbstractFactory;

class UkrainianSecondDish implements SecondDishInterface
{

    public function createMainCourse(): string
    {
        return 'Вареники';
    }
}