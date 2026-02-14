<?php

namespace App\Patterns\Creational\Prototype;

class Car
{
    private static array $prototypes = [];
    private CarType $carType;
    private float $engineCapacity;
    private int $seats;
    private int $cargoCapacity;

    private string $color;
    private string $licensePlate;

    private function __construct(
        CarType $carType,
        float   $engineCapacity,
        int     $seats,
        int     $cargoCapacity,
        string  $color = 'white',
        string  $licensePlate = ''
    )
    {
        $this->carType = $carType;
        $this->engineCapacity = $engineCapacity;
        $this->seats = $seats;
        $this->cargoCapacity = $cargoCapacity;
        $this->color = $color;
        $this->licensePlate = $licensePlate;
    }

    private static function getPrototype(CarType $type): Car
    {
        if (!isset(self::$prototypes[$type->value])) {
            $specs = $type->specs();
            self::$prototypes[$type->value] = new self(
                carType: $type,
                engineCapacity: $specs['engineCapacity'],
                seats: $specs['seats'],
                cargoCapacity: $specs['cargoCapacity'],
            );
        }

        return self::$prototypes[$type->value];
    }

    private function cloneCar(): Car
    {
        return clone $this;
    }

    public function __clone() { }

    public static function create(CarType $type, string $color = 'white', string $licensePlate = ''): Car
    {
        $newCar = self::getPrototype($type)->cloneCar();
        $newCar->color = $color;
        $newCar->licensePlate = $licensePlate;
        return $newCar;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function getLicensePlate(): string
    {
        return $this->licensePlate;
    }

    public function setLicensePlate(string $licensePlate): void
    {
        $this->licensePlate = $licensePlate;
    }

    public function getCarType(): CarType
    {
        return $this->carType;
    }

    public function getEngineCapacity(): float
    {
        return $this->engineCapacity;
    }

    public function getSeats(): int
    {
        return $this->seats;
    }

    public function getCargoCapacity(): int
    {
        return $this->cargoCapacity;
    }
}

