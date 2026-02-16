<?php

namespace App\Patterns\Structural\Bridge;

class UkrainianFood implements LunchInterface
{

    public function createFirstCourse(): string
    {
        return 'Борщ';
    }

    public function createSecondCourse(): string
    {
        return 'Вареники';
    }

    public function createFinalCourse(): string
    {
        return 'Сирники';
    }
}