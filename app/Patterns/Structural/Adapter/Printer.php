<?php

namespace App\Patterns\Structural\Adapter;

class Printer implements PrinterInterface
{
    public function print(string $title, string $content): string
    {
        return "<b>{$title}</b>\n\n{$content}";
    }
}
