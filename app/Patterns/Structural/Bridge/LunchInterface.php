<?php

namespace App\Patterns\Structural\Bridge;

interface LunchInterface
{
    public function createFirstCourse(): string;

    public function createSecondCourse(): string;

    public function createFinalCourse(): string;
}