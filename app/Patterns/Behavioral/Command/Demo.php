<?php

namespace App\Patterns\Behavioral\Command;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Command Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        return $output;
    }
}