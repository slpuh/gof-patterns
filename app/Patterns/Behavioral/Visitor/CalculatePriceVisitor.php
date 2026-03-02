<?php

namespace App\Patterns\Behavioral\Visitor;

class CalculatePriceVisitor implements PizzaVisitor
{
    private float $total = 0;
    public function visitBase(Base $element): void
    {
        $this->total += $element->getPrice();
    }

    public function visitSauce(Sauce $element): void
    {
        $this->total += $element->getPrice();
    }

    public function visitToppings(Toppings $element): void
    {
        $this->total += $element->getPrice();
    }

    public function visitPizza(Pizza $element): void
    {

    }

    public function getTotal(): float
    {
        return $this->total;
    }
}