<?php

namespace App\Patterns\Behavioral\Strategy;

class BubbleSort implements SortStrategyInterface
{
    public function sort(array $data): array
    {
        $n = count($data);

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($data[$j] > $data[$j + 1]) {
                    [$data[$j], $data[$j + 1]] = [$data[$j + 1], $data[$j]];
                }
            }
        }

        return $data;
    }
}

