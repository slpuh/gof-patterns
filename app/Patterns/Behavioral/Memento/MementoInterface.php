<?php

namespace App\Patterns\Behavioral\Memento;

interface MementoInterface
{
    public function getVersion(): int;
    public function getDocument(): string;
}
