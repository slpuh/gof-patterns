<?php

namespace App\Patterns\Creational\BuilderGof;

class Pizza
{
    private string $dough = '';
    private string $sauce = '';
    private string $size = '';
    private array $toppings = [];

    public function setDough(string $dough): void
    {
        $this->dough = $dough;
    }

    public function setSauce(string $sauce): void
    {
        $this->sauce = $sauce;
    }

    public function setSize(string $size): void
    {
        $this->size = $size;
    }

    public function addTopping(string $topping): void
    {
        $this->toppings[] = $topping;
    }

    public function getDough(): string
    {
        return $this->dough;
    }

    public function getSauce(): string
    {
        return $this->sauce;
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function getToppings(): array
    {
        return $this->toppings;
    }

    public function __toString(): string
    {
        $parts = [];

        if ($this->getSize()) {
            $parts[] = "Size: {$this->getSize()}";
        }
        if ($this->getDough()) {
            $parts[] = "Dough: {$this->getDough()}";
        }
        if ($this->getSauce()) {
            $parts[] = "Sauce: {$this->getSauce()}";
        }
        if ($this->getToppings()) {
            $parts[] = "Toppings: " . implode(', ', $this->getToppings());
        }

        return implode(' | ', $parts);
    }
}