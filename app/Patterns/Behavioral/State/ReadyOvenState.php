<?php

namespace App\Patterns\Behavioral\State;

class ReadyOvenState extends AbstractOvenState
{
    public function coolDown(Oven $oven): void
    {
        $oven->setState(OvenStateFactory::get(ColdOvenState::class));
    }

    public function overheat(Oven $oven): void
    {
        $oven->setState(OvenStateFactory::get(OverheatedOvenState::class));
    }

    public function bake(Oven $oven): string
    {
        return 'Піца готується.';
    }
}
