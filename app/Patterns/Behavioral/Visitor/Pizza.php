<?php

namespace App\Patterns\Behavioral\Visitor;

readonly class Pizza implements PizzaElement
{
    public function __construct(
        private string $name,
        private string $size,
        private array  $elements
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getSize(): string {
        return $this->size;
    }

    public function accept(PizzaVisitor $visitor): void {
        $visitor->visitPizza($this);
        foreach ($this->elements as $element) {
            $element->accept($visitor);
        }
    }
}
