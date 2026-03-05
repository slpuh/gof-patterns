<?php

namespace App\Patterns\Behavioral\Command;

class PizzaMaker
{
    private array $history = [];

    public function addCommand(Command $command): void
    {
        $command->execute();
        $this->history[] = $command;
    }

    public function undo(): void
    {
        if (empty($this->history)) {
            return;
        }

        $command = array_pop($this->history);
        $command?->undo();
    }
}

