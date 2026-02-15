<?php

namespace App\Patterns\Structural\Adapter;

class AdapterPrinter implements PrinterInterface
{
    private AdapteePrinter $adaptee;

    public function __construct(AdapteePrinter $adaptee)
    {
        $this->adaptee = $adaptee;
    }

    public function print(string $title, string $content): string
    {
        return $this->adaptee->друкувати($title, $content);
    }
}