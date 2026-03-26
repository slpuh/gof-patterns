<?php

namespace App\Patterns\Behavioral\TemplateMethod;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== State Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        return $output;
    }
}
