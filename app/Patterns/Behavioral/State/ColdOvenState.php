<?php

namespace App\Patterns\Behavioral\State;

class ColdOvenState extends AbstractOvenState
{
    public function heatUp(Oven $oven): void
    {
        $oven->setState(OvenStateFactory::get(ReadyOvenState::class));
    }

    public function overheat(Oven $oven): void
    {
        throw new InvalidOvenStateException('Піч холодна — неможливо перегріти');
    }

    public function bake(Oven $oven): string
    {
        throw new InvalidOvenStateException('Піч холодна — спочатку прогрійте');
    }
}
