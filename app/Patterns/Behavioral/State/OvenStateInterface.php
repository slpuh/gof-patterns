<?php

namespace App\Patterns\Behavioral\State;

interface OvenStateInterface

{
    public function coolDown(Oven $oven): void;
    public function heatUp(Oven $oven): void;
    public function overheat(Oven $oven): void;
    /** @throws InvalidOvenStateException */
    public function bake(Oven $oven): string;
}
