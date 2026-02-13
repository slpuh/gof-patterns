<?php

namespace App\Patterns\Creational\AbstractFactory;

class JapanFirstCourse implements FirstCourseInterface
{

    public function createSoup(): string
    {
        return 'Мисо суп';
    }
}