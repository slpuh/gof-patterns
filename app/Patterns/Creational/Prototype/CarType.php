<?php

namespace App\Patterns\Creational\Prototype;

enum CarType: string
{
    case Sedan = 'Sedan';
    case Truck = 'Truck';
    case Minivan = 'Minivan';

    public function specs(): array
    {
        return match ($this) {
            self::Sedan => ['engineCapacity' => 2.0, 'seats' => 5, 'cargoCapacity' => 400],
            self::Truck => ['engineCapacity' => 5.0, 'seats' => 3, 'cargoCapacity' => 5000],
            self::Minivan => ['engineCapacity' => 3.0, 'seats' => 7, 'cargoCapacity' => 800],
        };
    }
}