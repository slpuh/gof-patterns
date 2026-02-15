<?php

namespace App\Patterns\Creational\BuilderV2;

use InvalidArgumentException;

class PizzaBuilder
{
    private ?string $dough = null;
    private ?string $sauce = null;
    private ?string $size = null;
    private ?array $toppings = null;

    public function makeBase(string $dough, string $size): self
    {
        $this->dough = $dough;
        $this->size = $size;
        return $this;
    }

    public function addSauce(string $sauce): self
    {
        $this->sauce = $sauce;
        return $this;
    }

    public function addToppings(array $toppings): self
    {
        $this->toppings = $toppings;
        return $this;
    }


    public function build(): Pizza
    {
        if (!$this->dough || !$this->size) {
            throw new InvalidArgumentException("Dough and size are required.");
        }

        if (!in_array($this->size, Pizza::AVAILABLE_SIZES, true)) {
            throw new InvalidArgumentException("Invalid size.");
        }

        if (!$this->sauce) {
            throw new InvalidArgumentException("Sauce supply is required.");
        }

        if (empty($this->toppings)) {
            throw new InvalidArgumentException("You need to add at least one topping.");
        }

        return new Pizza(
            $this->dough,
            $this->size,
            $this->sauce,
            $this->toppings
        );
    }
}