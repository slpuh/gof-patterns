<?php

namespace App\Patterns\Creational\Singleton;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Singleton Pattern Demo ===\n";

        DatabaseConnection::resetInstances();

        $output[] = str_repeat('-', 40);

        $output[] = "Спроба створити більше 10 з'єднань (ліміт MAX_CONNECTIONS)...\n";
        for ($i = 1; $i <= 12; $i++) {
            $conn = DatabaseConnection::getInstance("host_$i", "db_$i");
            if ($conn === null) {
                $output[] = "З'єднання #$i: відхилено — досягнуто ліміт!";
            } else {
                $output[] = "З'єднання #$i: створено успішно";
            }
        }
        $output[] = "\nВсього з'єднань: " . DatabaseConnection::getInstanceCount();
        $output[] = str_repeat('-', 40);

        DatabaseConnection::resetInstances();

        return $output;
    }
}