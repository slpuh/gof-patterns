<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;

class AmbulanceHandler extends AbstractHandler
{
    public function handle(array $request): ?string
    {
        if ($request['issue'] === 'medical') {
            return "Швидка допомога: виїжджаємо до пацієнта (рівень небезпеки: {$request['level']})";
        }

        return parent::handle($request);
    }
}
