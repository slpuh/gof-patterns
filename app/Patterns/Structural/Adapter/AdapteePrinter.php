<?php

namespace App\Patterns\Structural\Adapter;

class AdapteePrinter
{
    public function друкувати(string $заголовок, string $зміст): string
    {
        return "<h1>{$заголовок}</h1>\n<p>{$зміст}</p>";
    }
}