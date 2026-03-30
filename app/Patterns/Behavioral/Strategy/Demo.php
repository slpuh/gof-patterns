<?php

namespace App\Patterns\Behavioral\Strategy;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Strategy Pattern Demo ===\n";

        $data = [5, 3, 8, 1, 9, 2, 7, 4, 6];
        $output[] = 'Вхідні дані: ' . implode(', ', $data);

        $sorter = new ListSorter(new BubbleSort());
        $output[] = 'BubbleSort:  ' . implode(', ', $sorter->sort($data));

        $sorter->setStrategy(new QuickSort());
        $output[] = 'QuickSort:   ' . implode(', ', $sorter->sort($data));

        $output[] = str_repeat('-', 40);

        return $output;
    }
}