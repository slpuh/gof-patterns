<?php

namespace Tests\Creational;

use App\Patterns\Creational\Prototype\Car;
use App\Patterns\Creational\Prototype\CarType;
use PHPUnit\Framework\TestCase;

class PrototypeTest extends TestCase
{
    public function testCreateSedanWithDefaults(): void
    {
        $car = Car::create(CarType::Sedan);

        $this->assertSame(CarType::Sedan, $car->getCarType());
        $this->assertSame(2.0, $car->getEngineCapacity());
        $this->assertSame(5, $car->getSeats());
        $this->assertSame(400, $car->getCargoCapacity());
        $this->assertSame('white', $car->getColor());
        $this->assertSame('', $car->getLicensePlate());
    }

    public function testCreateTruckWithCustomValues(): void
    {
        $car = Car::create(CarType::Truck, 'black', 'AA1234BB');

        $this->assertSame(CarType::Truck, $car->getCarType());
        $this->assertSame(5.0, $car->getEngineCapacity());
        $this->assertSame(3, $car->getSeats());
        $this->assertSame(5000, $car->getCargoCapacity());
        $this->assertSame('black', $car->getColor());
        $this->assertSame('AA1234BB', $car->getLicensePlate());
    }

    public function testCreateMinivanSpecs(): void
    {
        $car = Car::create(CarType::Minivan);

        $this->assertSame(CarType::Minivan, $car->getCarType());
        $this->assertSame(3.0, $car->getEngineCapacity());
        $this->assertSame(7, $car->getSeats());
        $this->assertSame(800, $car->getCargoCapacity());
    }

    public function testClonedCarsAreIndependent(): void
    {
        $car1 = Car::create(CarType::Sedan, 'red');
        $car2 = Car::create(CarType::Sedan, 'blue');

        $this->assertNotSame($car1, $car2);
        $this->assertSame($car1->getEngineCapacity(), $car2->getEngineCapacity());
        $this->assertSame('red', $car1->getColor());
        $this->assertSame('blue', $car2->getColor());
    }

    public function testMutationsDoNotAffectOtherClones(): void
    {
        $car1 = Car::create(CarType::Truck);
        $car2 = Car::create(CarType::Truck);

        $car1->setColor('green');
        $car1->setLicensePlate('XY9999ZZ');

        $this->assertSame('white', $car2->getColor());
        $this->assertSame('', $car2->getLicensePlate());
    }
}