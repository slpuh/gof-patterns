<?php

namespace App\Patterns\Structural\Bridge;

abstract class Dish
{
    public function __construct(
        protected LunchInterface $lunch
    ) {}

    abstract public function cook(): string;
    abstract public function serve(): string;
}