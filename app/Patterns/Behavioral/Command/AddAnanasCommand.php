<?php

namespace App\Patterns\Behavioral\Command;

readonly class AddAnanasCommand implements Command
{
    public function __construct(
        private PizzaInterface $pizza
    ) {}

    public function execute(): void
    {
        $this->pizza->addIngredient('Ананас');
    }

    public function undo(): void
    {
        $this->pizza->removeIngredient('Ананас');
    }
}

