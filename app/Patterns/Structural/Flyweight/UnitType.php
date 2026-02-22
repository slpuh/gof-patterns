<?php

namespace App\Patterns\Structural\Flyweight;

readonly class UnitType
{
    public function __construct(
        private string $name,
        private string $texture,
        private string $sound,
    ) {}

    public function render(float $x, float $y): string
    {
        return "Назва: [{$this->name}] | "
            . "текстура: {$this->texture} | "
            . "звук: {$this->sound} | "
            . "координати: ({$x}, {$y})\n";
    }
}