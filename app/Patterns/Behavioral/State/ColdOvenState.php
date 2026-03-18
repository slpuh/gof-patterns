<?php

namespace App\Patterns\Behavioral\State;

class ColdOvenState implements OvenStateInterface
{

    public function cold(Oven $oven): void
    {
    }

    public function ready(Oven $oven): void
    {
        $oven->setState(new ReadyOvenState());
    }

    public function overheating(Oven $oven): void
    {
        throw new InvalidOvenStateException('Піч холодна — неможливо перегріти');
    }

    public function bake(): string
    {
        throw new InvalidOvenStateException('Піч холодна — спочатку прогрійте');
    }
}
