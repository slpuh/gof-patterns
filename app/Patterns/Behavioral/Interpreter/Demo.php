<?php

namespace App\Patterns\Behavioral\Interpreter;

use App\Patterns\Behavioral\Visitor\Base;
use App\Patterns\Behavioral\Visitor\CalculatePriceVisitor;
use App\Patterns\Behavioral\Visitor\CookPizzaVisitor;
use App\Patterns\Behavioral\Visitor\Pizza;
use App\Patterns\Behavioral\Visitor\Sauce;
use App\Patterns\Behavioral\Visitor\Toppings;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Interpreter Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        return $output;
    }
}