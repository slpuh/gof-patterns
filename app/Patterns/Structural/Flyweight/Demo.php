<?php

namespace App\Patterns\Structural\Flyweight;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Flyweight Pattern Demo ===\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Створюємо армію армію «Танки + піхота»: 2 танки і 6 піхотинців:\n";

        $army1 = new Army('Танки + піхота');
        $army1->addUnit(1, 2, 'Танк', 'tank.png', 'tank.wav');
        $army1->addUnit(3, 4, 'Танк', 'tank.png', 'tank.wav');
        $army1->addUnit(5, 6, 'Піхотинець', 'inf.png', 'inf.wav');
        $army1->addUnit(7, 8, 'Піхотинець', 'inf.png', 'inf.wav');
        $army1->addUnit(9, 10, 'Піхотинець', 'inf.png', 'inf.wav');
        $army1->addUnit(2, 5, 'Піхотинець', 'inf.png', 'inf.wav');
        $army1->addUnit(4, 7, 'Піхотинець', 'inf.png', 'inf.wav');
        $army1->addUnit(6, 9, 'Піхотинець', 'inf.png', 'inf.wav');

        $output[] = $army1->render();
        $output[] = $army1->showStats();
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Переміщуємо армію «Танки + піхота» на (x=10, y=5):\n";

        $army1->move(10, 5);
        $output[] = $army1->render();
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Створюємо армію «Піхота + кавалерія»: 4 піхотинця і 2 кавалериста\n";

        $army2 = new Army('Піхота + кавалерія');
        $army2->addUnit(0, 0, 'Піхотинець', 'inf.png', 'inf.wav');
        $army2->addUnit(1, 1, 'Піхотинець', 'inf.png', 'inf.wav');
        $army2->addUnit(2, 2, 'Піхотинець', 'inf.png', 'inf.wav');
        $army2->addUnit(3, 3, 'Піхотинець', 'inf.png', 'inf.wav');
        $army2->addUnit(4, 4, 'Кавалерист', 'cav.png', 'cav.wav');
        $army2->addUnit(5, 5, 'Кавалерист', 'cav.png', 'cav.wav');

        $output[] = $army2->render();
        $output[] = $army2->showStats();

        return $output;
    }
}