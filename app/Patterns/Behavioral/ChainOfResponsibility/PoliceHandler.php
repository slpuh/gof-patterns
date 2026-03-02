<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;


class PoliceHandler extends AbstractHandler
{
    public function handle(array $request): ?string
    {
        if ($request['issue'] === 'crime') {
            return "Поліція: виїжджаємо на місце злочину (рівень небезпеки: {$request['level']})";
        }

        return parent::handle($request);
    }
}