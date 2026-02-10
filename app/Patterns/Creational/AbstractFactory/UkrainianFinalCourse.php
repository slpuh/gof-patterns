<?php

namespace App\Patterns\Creational\AbstractFactory;

class UkrainianFinalCourse implements FinalCourseInterface
{

    public function createDessert(): string
    {
        return 'Сирники';
    }
}