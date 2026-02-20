<?php

namespace App\Patterns\Structural\Facade;

class Demo
{
    /**
     * @throws \SoapFault
     */
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Facade Pattern Demo ===\n";
        $output[] = str_repeat('-', 40) . "\n";

        $calculator = new CalculatorFacade();

        $a = 10;
        $b = 3;

        $output[] = "Виклик: \$calculator->add({$a}, {$b})\n";
        $output[] = "Результат: " . $calculator->add($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->subtract({$a}, {$b})\n";
        $output[] = "Результат: " . $calculator->subtract($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->multiply({$a}, {$b})\n";
        $output[] = "Результат: " . $calculator->multiply($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->divide({$a}, {$b})\n";
        $output[] = "Результат: " . $calculator->divide($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        return $output;
    }
}