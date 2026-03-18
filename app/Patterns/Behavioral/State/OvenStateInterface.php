<?php

namespace App\Patterns\Behavioral\State;

interface OvenStateInterface
{
    public function cold(Oven $oven): void;
    public function ready(Oven $oven): void;
    public function overheating(Oven $oven): void;
    /** @throws InvalidOvenStateException */
    public function bake(): string;
}
