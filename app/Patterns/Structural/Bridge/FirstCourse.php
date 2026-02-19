<?php

namespace App\Patterns\Structural\Bridge;

class FirstCourse extends Dish
{
    public function __construct(LunchInterface $lunch)
    {
        parent::__construct($lunch);
    }

    public function cook(): string
    {
        return 'Варимо першу страву: ' . $this->lunch->createFirstCourse();
    }

    public function serve(): string
    {
        return 'Подаємо ' . $this->lunch->createFirstCourse() . ' в глибокій тарілці';
    }
}