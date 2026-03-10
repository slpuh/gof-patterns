<?php

namespace App\Patterns\Behavioral\Command;

readonly class AddBaconCommand implements Command
{
    public function __construct(
        private PizzaInterface $pizza
    ) {}

    public function execute(): void
    {
        $this->pizza->addIngredient('Бекон');
    }

    public function undo(): void
    {
        $this->pizza->removeIngredient('Бекон');
    }
}

