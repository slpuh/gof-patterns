<?php

namespace App\Patterns\Creational\AbstractFactory;

class UkrainianLunch implements LunchFactory
{

    public function createFirstCourse(): FirstCourseInterface
    {
        return new UkrainianFirstCourse();
    }

    public function createSecondDish(): SecondDishInterface
    {
        return new UkrainianSecondDish();
    }

    public function createDessert(): FinalCourseInterface
    {
        return new UkrainianFinalCourse();
    }
}