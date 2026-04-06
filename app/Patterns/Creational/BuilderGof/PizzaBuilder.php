<?php

namespace App\Patterns\Creational\BuilderGof;

class PizzaBuilder implements PizzaBuilderInterface
{
    private Pizza $pizza;

    public function __construct()
    {
        $this->reset();
    }

    private function reset(): void
    {
        $this->pizza = new Pizza();
    }

    public function setDough(string $dough): PizzaBuilderInterface
    {
        $this->pizza->setDough($dough);
        return $this;
    }

    public function setSauce(string $sauce): PizzaBuilderInterface
    {
        $this->pizza->setSauce($sauce);
        return $this;
    }

    public function setSize(string $size): PizzaBuilderInterface
    {
        $this->pizza->setSize($size);
        return $this;
    }

    public function addTopping(string $topping): PizzaBuilderInterface
    {
        $this->pizza->addTopping($topping);
        return $this;
    }

    public function getPizza(): Pizza
    {
        $pizza = $this->pizza;
        $this->reset();
        return $pizza;
    }
}