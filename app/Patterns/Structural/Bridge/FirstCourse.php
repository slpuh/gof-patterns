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
        // TODO: Implement cook() method.
    }

    public function serve(): string
    {
        // TODO: Implement serve() method.
    }
}