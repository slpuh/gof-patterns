<?php

namespace App\Patterns\Behavioral\Observer;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Observer Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        return $output;
    }
}