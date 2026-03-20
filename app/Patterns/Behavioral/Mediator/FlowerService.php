<?php

namespace App\Patterns\Behavioral\Mediator;

class FlowerService implements ServiceInterface
{
    /**
     * @param array{address: string} $details
     */
    public function execute(array $details): string
    {
        $address = $details['address'] ?? 'адресу не вказано';
        return "Квіти доставлено на адресу: $address";
    }
}