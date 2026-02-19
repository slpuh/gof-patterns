<?php

namespace App\Patterns\Structural\Composite;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Composite Pattern Demo ===\n";

        $leaf1 = new Leaf(5);
        $leaf2 = new Leaf(10);
        $leaf3 = new Leaf(3);
        $leaf4 = new Leaf(17);

        $output[] = "--- Початкові значення для  root->increment() ---";
        $output[] = "\nLeaf1: {$leaf1->getValue()}, Leaf2: {$leaf2->getValue()}, Leaf3: {$leaf3->getValue()}, Leaf4: {$leaf4->getValue()}";

        $branch = new Composite();
        $branch->add($leaf3);
        $branch->add($leaf4);

        $root = new Composite();
        $root->add($leaf1);
        $root->add($leaf2);
        $root->add($branch);

        $output[] = "\n--- Структура ---";
        $output[] = "\nRoot -> [Leaf1({$leaf1->getValue()}), Leaf2({$leaf2->getValue()}), Branch -> [{$leaf3->getValue()}, {$leaf4->getValue()}]]";

        $output[] = "\n--- Виконання root->increment() ---";
        $root->increment();
        $output[] = "\nLeaf1: {$leaf1->getValue()}, Leaf2: {$leaf2->getValue()}, Leaf3: {$leaf3->getValue()}, Leaf4: {$leaf4->getValue()}\n";

        $output[] = str_repeat('-', 40);

        $output[] = "\n--- Початкові значення для  root->decrement() ---";
        $output[] = "\nLeaf1: {$leaf1->getValue()}, Leaf2: {$leaf2->getValue()}, Leaf3: {$leaf3->getValue()}, Leaf4: {$leaf4->getValue()}";

        $output[] = "\n--- Структура ---";
        $output[] = "\nRoot -> [Leaf1({$leaf1->getValue()}), Leaf2({$leaf2->getValue()}), Branch -> [{$leaf3->getValue()}, {$leaf4->getValue()}]]";

        $output[] = "\n--- Виконання root->decrement() ---";
        $root->decrement();
        $output[] = "\nLeaf1: {$leaf1->getValue()}, Leaf2: {$leaf2->getValue()}, Leaf3: {$leaf3->getValue()}, Leaf4: {$leaf4->getValue()}";

        return $output;
    }
}