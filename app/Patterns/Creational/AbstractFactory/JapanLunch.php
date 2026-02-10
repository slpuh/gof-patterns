<?php

namespace App\Patterns\Creational\AbstractFactory;

class JapanLunch implements LunchFactory
{

    public function createFirstCourse(): FirstCourseInterface
    {
        return new JapanFirstCourse();
    }

    public function createSecondDish(): SecondDishInterface
    {
        return new JapanSecondDish();
    }

    public function createDessert(): FinalCourseInterface
    {
        return new JapanFinalCourse();
    }
}