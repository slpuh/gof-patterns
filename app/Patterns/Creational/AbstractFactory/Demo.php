<?php

namespace App\Patterns\Creational\AbstractFactory;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Abstract Factory Pattern Demo ===\n";

        $lunches = [
            'Ukrainian' => new UkrainianLunch(),
            'American'  => new AmericanLunch(),
            'Japanese'  => new JapanLunch(),
        ];

        foreach ($lunches as $name => $lunch) {
            $output[] = "$name Lunch:\n";
            $output[] = $lunch->createFirstCourse()->createSoup();
            $output[] = $lunch->createSecondDish()->createMainCourse();
            $output[] = $lunch->createDessert()->createDessert() . "\n";
            $output[] = str_repeat('-', 40);
        }

        return $output;
    }
}