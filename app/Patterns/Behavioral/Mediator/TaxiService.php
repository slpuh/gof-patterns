<?php

namespace App\Patterns\Behavioral\Mediator;

class TaxiService implements ServiceInterface
{
    /**
     * @param array{destination: string} $details
     */
    public function execute(array $details): string
    {
        $destination = $details['destination'] ?? 'напрямок не вказано';
        return "Таксі подано, їдемо до: $destination";
    }
}