<?php

namespace App\Patterns\Structural\Adapter;

interface PrinterInterface
{
    public function print(string $title, string $content): string;
}