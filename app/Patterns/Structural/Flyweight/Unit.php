<?php

namespace App\Patterns\Structural\Flyweight;

class Unit
{
    public function __construct(
        private float $x,
        private float $y,
        private readonly UnitType $type,
    ) {}

    public function move(float $x, float $y): void
    {
        $this->x += $x;
        $this->y += $y;
    }

    public function render(): string
    {
        return $this->type->render($this->x, $this->y);
    }
}
