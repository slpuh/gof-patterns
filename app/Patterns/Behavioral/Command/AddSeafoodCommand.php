<?php

namespace App\Patterns\Behavioral\Command;

readonly class AddSeafoodCommand implements Command
{
    public function __construct(
        private Pizza $pizza
    ) {}

    public function execute(): void
    {
        $this->pizza->addIngredient('Морепродукти');
    }

    public function undo(): void
    {
        $this->pizza->removeIngredient('Морепродукти');
    }
}
