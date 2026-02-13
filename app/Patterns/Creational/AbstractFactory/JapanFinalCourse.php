<?php

namespace App\Patterns\Creational\AbstractFactory;

class JapanFinalCourse implements FinalCourseInterface
{

    public function createDessert(): string
    {
        return 'Моти';
    }
}