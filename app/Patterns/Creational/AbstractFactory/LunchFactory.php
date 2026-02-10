<?php

namespace App\Patterns\Creational\AbstractFactory;

interface LunchFactory
{
    public function createFirstCourse(): FirstCourseInterface;

    public function createSecondDish(): SecondDishInterface;

    public function createDessert(): FinalCourseInterface;
}