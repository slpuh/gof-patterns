<?php

namespace App\Patterns\Behavioral\TemplateMethod;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Template Method Pattern Demo ===\n";
        $output[] = str_repeat('-', 40);

        $dateWriter = new DateFileWriter();
        $output[] = "\n" . $dateWriter->write();

        $timeWriter = new TimeFileWriter();
        $output[] = "\n" . $timeWriter->write();

        $output[] = "\n" . str_repeat('-', 40);

        return $output;
    }
}

