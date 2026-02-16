<?php

namespace App\Patterns\Structural\Bridge;

class JapaneseFood implements LunchInterface
{

    public function createFirstCourse(): string
    {
        return 'Мисо суп';
    }

    public function createSecondCourse(): string
    {
        return 'Суши';
    }

    public function createFinalCourse(): string
    {
        return 'Моти';
    }
}