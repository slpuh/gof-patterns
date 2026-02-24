<?php

namespace App\Patterns\Behavioral\Visitor;

interface PizzaElement
{
    public function accept(PizzaVisitor $visitor): void;
}