<?php

namespace App\Patterns\Structural\Composite;

class Composite implements Component
{
    private array $children = [];

    public function add(Component $child): void
    {
        $this->children[] = $child;
    }

    public function increment(): void
    {
        foreach ($this->children as $child) {
            $child->increment();
        }
    }

    public function decrement(): void
    {
        foreach ($this->children as $child) {
            $child->decrement();
        }
    }
}