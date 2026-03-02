<?php

namespace App\Patterns\Behavioral\Visitor;

readonly class Sauce implements PizzaElement
{
    public function __construct(
        private string $sauce,
        private float $price
    ) {}

    public function getSauce(): string
    {
        return $this->sauce;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function accept(PizzaVisitor $visitor): void
    {
        $visitor->visitSauce($this);
    }
}

