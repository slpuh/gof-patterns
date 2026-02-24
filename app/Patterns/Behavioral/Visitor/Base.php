<?php

namespace App\Patterns\Behavioral\Visitor;

readonly class Base implements PizzaElement
{
    public function __construct(
        private string $base,
        private float $price
    ) {}

    public function getBase(): string
    {
        return $this->base;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function accept(PizzaVisitor $visitor): void
    {
        $visitor->visitBase($this);
    }
}