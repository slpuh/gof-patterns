<?php

namespace App\Patterns\Behavioral\Memento;

class EditorHistory
{
    private array $history = [];

    public function push(MementoInterface $memento): void
    {
        $this->history[$memento->getVersion()] = $memento;
    }

    public function get(int $version): ?MementoInterface
    {
        return $this->history[$version] ?? null;
    }
}

