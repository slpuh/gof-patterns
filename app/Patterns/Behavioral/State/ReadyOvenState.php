<?php

namespace App\Patterns\Behavioral\State;

class ReadyOvenState implements OvenStateInterface
{

    public function cold(Oven $oven): void
    {
        $oven->setState(new ColdOvenState());
    }

    public function ready(Oven $oven): void
    {
    }

    public function overheating(Oven $oven): void
    {
        $oven->setState(new OverheatingOvenState());
    }

    public function bake(): string
    {
        return 'Піца готується.';
    }
}
