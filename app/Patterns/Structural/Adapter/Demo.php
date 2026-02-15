<?php

namespace App\Patterns\Structural\Adapter;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $title = 'Design Patterns';
        $content = 'Adapter converts the interface of a class into another interface clients expect.';

        $output[] = "=== Adapter Pattern Demo ===\n";

        $printer = new Printer();
        $output[] = "Printer:";
        $output[] = $printer->print($title, $content);

        $adapter = new AdapterPrinter(new AdapteePrinter());
        $output[] = "\nAdapterPrinter (adapts AdapteePrinter):";
        $output[] = $adapter->print($title, $content);

        return $output;
    }
}