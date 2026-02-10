<?php

namespace App\Patterns\Creational\AbstractFactory;

class UkrainianFirstCourse implements FirstCourseInterface
{

    public function createSoup(): string
    {
        return 'Борщ';
    }
}