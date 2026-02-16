<?php

namespace App\Patterns\Structural\Bridge;

class AmericanFood implements LunchInterface
{

    public function createFirstCourse(): string
    {
        return 'Клем чаудер';
    }

    public function createSecondCourse(): string
    {
        return 'Стейк';
    }

    public function createFinalCourse(): string
    {
        return 'Чизкейк';
    }
}