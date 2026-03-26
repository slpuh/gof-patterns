<?php

namespace App\Patterns\Behavioral\State;

class OverheatedOvenState extends AbstractOvenState
{
    public function coolDown(Oven $oven): void
    {
        $oven->setState(OvenStateFactory::get(ColdOvenState::class));
    }

    public function heatUp(Oven $oven): void
    {
        $oven->setState(OvenStateFactory::get(ReadyOvenState::class));
    }

    public function bake(Oven $oven): string
    {
        throw new InvalidOvenStateException('Піч перегріта — повинна охолонути');
    }
}

