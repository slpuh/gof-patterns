<?php

namespace App\Patterns\Behavioral\Command;

readonly class AddBaconCommand implements Command
{
    public function __construct(
        private Pizza $pizza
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
