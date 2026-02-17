<?php

namespace App\Patterns\Structural\Decorator;
class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Decorator Pattern Demo ===\n";

        // Проста піца з сиром
        $pizza1 = new PizzaBase();
        $pizza1 = new CheeseDecorator($pizza1);

        $output[] = "Замовлення 1: Проста піца з сиром\n";
        $output[] = "Склад: {$pizza1->description()} (" . implode(', ', $pizza1->getIngredients()) . ")\n";
        $output[] = "Вартість: {$pizza1->price()} грн\n";
        $output[] = str_repeat('-', 40) . "\n";

        // М'ясна з сиром та грибами
        $pizza2 = new PizzaBase();
        $pizza2 = new CheeseDecorator($pizza2);
        $pizza2 = new BaconDecorator($pizza2);
        $pizza2 = new MushroomsDecorator($pizza2);

        $output[] = "Замовлення 2: М'ясна з сиром та грибами\n";
        $output[] = "Склад: {$pizza2->description()} (" . implode(', ', $pizza2->getIngredients()) . ")\n";
        $output[] = "Вартість: {$pizza2->price()} грн\n";
        $output[] = str_repeat('-', 40) . "\n";

        // Морська з ананасами
        $pizza3 = new PizzaBase();
        $pizza3 = new SeafoodDecorator($pizza3);
        $pizza3 = new PineappleDecorator($pizza3);

        $output[] = "Замовлення 3: Морська з ананасами\n";
        $output[] = "Склад: {$pizza3->description()} (" . implode(', ', $pizza3->getIngredients()) . ")\n";
        $output[] = "Вартість: {$pizza3->price()} грн\n";
        $output[] = str_repeat('-', 40) . "\n";

        // Піца з усіма додатками
        $pizza4 = new PizzaBase();
        $pizza4 = new CheeseDecorator($pizza4);
        $pizza4 = new BaconDecorator($pizza4);
        $pizza4 = new MushroomsDecorator($pizza4);
        $pizza4 = new SeafoodDecorator($pizza4);
        $pizza4 = new PineappleDecorator($pizza4);

        $output[] = "Замовлення 4: Піца з усіма додатками\n";
        $output[] = "Склад: {$pizza4->description()} (" . implode(', ', $pizza4->getIngredients()) . ")\n";
        $output[] = "Вартість: {$pizza4->price()} грн\n";
        $output[] = str_repeat('-', 40) . "\n";

        return $output;
    }
}