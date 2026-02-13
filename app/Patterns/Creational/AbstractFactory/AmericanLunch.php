<?php

namespace App\Patterns\Creational\AbstractFactory;

class AmericanLunch implements LunchFactory
{

    public function createFirstCourse(): FirstCourseInterface
    {
        return new AmericanFirstCourse();
    }

    public function createSecondDish(): SecondDishInterface
    {
        return new AmericanSecondDish();
    }

    public function createDessert(): FinalCourseInterface
    {
        return new AmericanFinalCourse();
    }
}