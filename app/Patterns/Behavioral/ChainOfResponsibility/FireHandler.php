<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;

use App\Patterns\Behavioral\ChainOfResponsibility\AbstractHandler;

class FireHandler extends AbstractHandler
{
    public function handle(array $request): ?string
    {
        if ($request['issue'] === 'fire') {
            return "Пожежна служба: виїжджаємо гасити пожежу (рівень небезпеки: {$request['level']})";
        }

        return parent::handle($request);
    }
}