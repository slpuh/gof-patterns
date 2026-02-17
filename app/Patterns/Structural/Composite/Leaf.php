<?php

namespace App\Patterns\Structural\Composite;

class Leaf implements Component
{
    public function __construct(
        private int $value = 0
    ) {}

    public function increment(): void
    {
        $this->value++;
    }

    public function decrement(): void
    {
        $this->value--;
    }

    public function getValue(): int
    {
        return $this->value;
    }
}