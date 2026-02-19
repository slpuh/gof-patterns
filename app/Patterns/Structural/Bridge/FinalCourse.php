<?php

namespace App\Patterns\Structural\Bridge;

class FinalCourse extends Dish
{
    public function __construct(LunchInterface $lunch)
    {
        parent::__construct($lunch);
    }

    public function cook(): string
    {
        return 'Готуємо третю страву: ' . $this->lunch->createFinalCourse();
    }

    public function serve(): string
    {
        return 'Подаємо ' . $this->lunch->createFinalCourse() . ' в десертному посуді';
    }
}