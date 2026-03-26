<?php

namespace App\Patterns\Behavioral\State;

abstract class AbstractOvenState implements OvenStateInterface
{
    public function coolDown(Oven $oven): void {}
    public function heatUp(Oven $oven): void {}
    public function overheat(Oven $oven): void {}
}