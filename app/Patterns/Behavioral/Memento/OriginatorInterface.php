<?php

namespace App\Patterns\Behavioral\Memento;

interface OriginatorInterface
{
    public function save(): MementoInterface;
    public function restore(MementoInterface $memento): void;
}
