<?php

namespace App\Patterns\Creational\AbstractFactory;

class AmericanFirstCourse implements FirstCourseInterface
{

    public function createSoup(): string
    {
        return 'Клем чаудер';
    }
}