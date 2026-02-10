<?php

namespace App\Patterns\Creational\AbstractFactory;

class AmericanFinalCourse implements FinalCourseInterface
{

    public function createDessert(): string
    {
        return 'Чизкейк';
    }
}