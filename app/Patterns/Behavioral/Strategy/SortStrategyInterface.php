<?php

namespace App\Patterns\Behavioral\Strategy;

interface SortStrategyInterface
{
    public function sort(array $data): array;
}
