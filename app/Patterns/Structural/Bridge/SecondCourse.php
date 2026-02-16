<?php

namespace App\Patterns\Structural\Bridge;

class SecondCourse extends Dish
{
    public function __construct(LunchInterface $lunch)
    {
        parent::__construct($lunch);
    }

    public function cook(): string
    {
        return 'Готуємо другу страву: ' . $this->lunch->createSecondCourse();
    }

    public function serve(): string
    {
        return 'Подаємо ' . $this->lunch->createSecondCourse() . ' в пласкій тарілці';
    }
}