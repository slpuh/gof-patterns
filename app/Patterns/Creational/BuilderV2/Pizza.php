<?php

namespace App\Patterns\Creational\BuilderV2;

final class Pizza
{
    public const AVAILABLE_SIZES = ['Маленька', 'Середня', 'Велика'];

    public function __construct(
        private readonly string $dough,
        private readonly string $size,
        private readonly string $sauce,
        private readonly array $toppings
    ) {}

    public static function builder(): PizzaBuilder
    {
        return new PizzaBuilder();
    }

    public function __toString(): string
    {
        $parts = [];

        if ($this->size) {
            $parts[] = "Size: {$this->size}";
        }

        if ($this->dough) {
            $parts[] = "Dough: {$this->dough}";
        }

        if ($this->sauce) {
            $parts[] = "Sauce: {$this->sauce}";
        }

        if ($this->toppings) {
            $parts[] = "Toppings: " . implode(', ', $this->toppings);
        }

        return implode(' | ', $parts);
    }
}