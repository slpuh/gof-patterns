<?php

namespace App\Patterns\Creational\FactoryMethod;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Factory Method Pattern Demo ===\n";

        $ovens = [
            new PizzaOven(),
            new CakeOven(),
            new GooseOven(),
        ];

        $params = ['Pepperoni', 'Chocolate', 'Christmas'];

        foreach ($ovens as $i => $oven) {
            $output[] = $oven->cook($params[$i]);
            $output[] = str_repeat('-', 40);
        }

        return $output;
    }
}