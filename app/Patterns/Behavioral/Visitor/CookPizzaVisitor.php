<?php

namespace App\Patterns\Behavioral\Visitor;


class CookPizzaVisitor implements PizzaVisitor
{
    private string $pizza = '';

    public function visitBase(Base $element): void
    {
        $this->pizza .= "Основа: {$element->getBase()}\n";
    }

    public function visitSauce(Sauce $element): void
    {
        $this->pizza .= "Соус: {$element->getSauce()}\n";
    }

    public function visitToppings(Toppings $element): void
    {
        $this->pizza .= "Додатки: " . implode(', ', $element->getToppings()) . "\n";
    }

    public function visitPizza(Pizza $element): void
    {
        $this->pizza .= "Назва: {$element->getName()}\n";
        $this->pizza .= "Розмір: {$element->getSize()}\n";
    }

    public function getPizza(): string
    {
        return $this->pizza;
    }
}