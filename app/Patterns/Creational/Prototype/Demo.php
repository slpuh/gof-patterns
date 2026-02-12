<?php

namespace App\Patterns\Creational\Prototype;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Prototype Pattern Demo ===\n";

        $sedan = Car::create(CarType::Sedan, 'red', 'AA1234BB');
        $truck = Car::create(CarType::Truck, 'black', 'CC5678DD');
        $minivan = Car::create(CarType::Minivan);

        foreach ([$sedan, $truck, $minivan] as $car) {
            $output[] = sprintf(
                "%s | Engine: %.1fL | Seats: %d | Cargo: %dkg | Color: %s | Plate: %s",
                $car->getCarType()->value,
                $car->getEngineCapacity(),
                $car->getSeats(),
                $car->getCargoCapacity(),
                $car->getColor(),
                $car->getLicensePlate() ?: 'N/A'
            );
        }

        return $output;
    }
}