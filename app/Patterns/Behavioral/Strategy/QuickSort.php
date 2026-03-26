<?php

namespace App\Patterns\Behavioral\Strategy;

class QuickSort implements SortStrategyInterface
{
    public function sort(array $data): array
    {
        if (count($data) <= 1) {
            return $data;
        }

        $pivot = $data[0];
        $left = [];
        $right = [];

        $n = count($data);
        for ($i = 1; $i < $n; $i++) {
            if ($data[$i] <= $pivot) {
                $left[] = $data[$i];
            } else {
                $right[] = $data[$i];
            }
        }

        return array_merge($this->sort($left), [$pivot], $this->sort($right));
    }
}