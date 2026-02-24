<?php

namespace App\Patterns\Behavioral\Visitor;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Visitor Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        $margherita = new Pizza('Маргарита', 'Велика', [
            new Base('Тісто', 90.0),
            new Sauce('Томатний', 20.0),
            new Toppings(['Сир моцарела', 'Помідор'], 70.0),
        ]);

        $cookVisitor = new CookPizzaVisitor();
        $margherita->accept($cookVisitor);
        $output[] = $cookVisitor->getPizza();

        $priceVisitor = new CalculatePriceVisitor();
        $margherita->accept($priceVisitor);
        $output[] = "Ціна Маргарити: {$priceVisitor->getTotal()} грн\n";

        $output[] = str_repeat('-', 40);

        $seafood = new Pizza('Морська', 'Середня', [
            new Base('Тісто', 90.0),
            new Sauce('Вершковий', 35.0),
            new Toppings(['Креветки', 'Кальмар', 'Сир'], 245.0),
        ]);

        $cookVisitor2 = new CookPizzaVisitor();
        $seafood->accept($cookVisitor2);
        $output[] = $cookVisitor2->getPizza();

        $priceVisitor2 = new CalculatePriceVisitor();
        $seafood->accept($priceVisitor2);
        $output[] = "Ціна Морської: {$priceVisitor2->getTotal()} грн\n";

        return $output;
    }
}