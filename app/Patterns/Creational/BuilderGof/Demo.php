<?php

namespace App\Patterns\Creational\BuilderGof;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Builder Pattern Demo ===\n";

        $builder = new PizzaBuilder();

        $output[] = "Піца з сиром та беконом\n";

        $pizza1 = $builder
            ->setSize('Велика')
            ->setDough('Тонке')
            ->setSauce('Томатний')
            ->addTopping('Сир')
            ->addTopping('Бекон')
            ->getPizza();

        $output[] = "Піца 1: {$pizza1}\n";
        $output[] = "Гавайська піца з ананасом\n";

        $pizza2 = $builder
            ->setSize('Середня')
            ->setDough('Товсте')
            ->setSauce('Барбекю')
            ->addTopping('Сир')
            ->addTopping('Ананас')
            ->addTopping('Бекон')
            ->getPizza();

        $output[] = "Піца 2: {$pizza2}\n";

        $output[] = "Піца з морепродуктами\n";

        $pizza3 = $builder
            ->setSize('Маленька')
            ->setDough('Традиційне')
            ->setSauce('Вершковий')
            ->addTopping('Сир')
            ->addTopping('Морепродукти')
            ->addTopping('Гриби')
            ->getPizza();

        $output[] = "Піца 3: {$pizza3}\n";

        return $output;
    }
}