<?php

namespace App\Patterns\Behavioral\Visitor;

readonly class Toppings implements PizzaElement
{
    public function __construct(
        private array $toppings,
        private float $price
    ) {}

    public function getToppings(): array
    {
        return $this->toppings;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function accept(PizzaVisitor $visitor): void
    {
        $visitor->visitToppings($this);
    }
}
