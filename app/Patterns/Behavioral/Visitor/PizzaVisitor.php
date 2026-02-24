<?php

namespace App\Patterns\Behavioral\Visitor;

interface PizzaVisitor
{
    public function visitPizza(Pizza $element): void;
    public function visitBase(Base $element): void;
    public function visitSauce(Sauce $element): void;
    public function visitToppings(Toppings $element): void;

}