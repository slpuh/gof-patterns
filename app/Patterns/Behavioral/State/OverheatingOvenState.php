<?php

namespace App\Patterns\Behavioral\State;

class OverheatingOvenState implements OvenStateInterface
{

    public function cold(Oven $oven): void
    {
        $oven->setState(new ColdOvenState());
    }

    public function ready(Oven $oven): void
    {
        $oven->setState(new ReadyOvenState());
    }

    public function overheating(Oven $oven): void
    {
    }

    public function bake(): string
    {
        throw new InvalidOvenStateException('Піч перегріта — повинна охолонути');
    }
}

