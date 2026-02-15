<?php

namespace App\Patterns\Creational\BuilderV2;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Builder Pattern Demo ===\n";

        $output[] = "Піца з сиром та беконом\n";

        $pizza = Pizza::builder()
            ->makeBase('Тонке', 'Маленька')
            ->addSauce('Томатний')
            ->addToppings(['Сир', 'Ананас', 'Бекон'])
            ->build();

        $output[] = "Піца 1: {$pizza}\n";

        $output[] = "Гавайська піца з ананасом\n";

        $hawaiian = Pizza::builder()
            ->makeBase('Товсте', 'Середня')
            ->addSauce('Барбекю')
            ->addToppings(['Сир', 'Ананас', 'Шинка'])
            ->build();

        $output[] = "Піца 2: {$hawaiian}\n";

        return $output;
    }
}