<?php

namespace App\Patterns\Behavioral\Command;


readonly class AddMushroomsCommand implements Command
{
    public function __construct(
        private PizzaInterface $pizza
    ) {}

    public function execute(): void
    {
        $this->pizza->addIngredient('Гриби');
    }

    public function undo(): void
    {
        $this->pizza->removeIngredient('Гриби');
    }
}


