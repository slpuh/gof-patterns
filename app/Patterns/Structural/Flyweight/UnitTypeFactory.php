<?php

namespace App\Patterns\Structural\Flyweight;

class UnitTypeFactory
{
    private array $types = [];

    public function getType(string $name, string $texture, string $sound): UnitType
    {
        $key = "{$name}_{$texture}_{$sound}";

        if (!isset($this->types[$key])) {
            $this->types[$key] = new UnitType($name, $texture, $sound);
        }

        return $this->types[$key];
    }

    public function getTypeCount(): int
    {
        return count($this->types);
    }
}