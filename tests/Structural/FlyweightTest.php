<?php

namespace Tests\Structural;

use App\Patterns\Structural\Flyweight\Army;
use App\Patterns\Structural\Flyweight\UnitTypeFactory;
use PHPUnit\Framework\TestCase;

class FlyweightTest extends TestCase
{
    private UnitTypeFactory $factory;

    protected function setUp(): void
    {
        $this->factory = new UnitTypeFactory();
    }

    public function testFactoryReturnsSameInstanceForSameParams(): void
    {
        $t1 = $this->factory->getType('Танк', 'tank.png', 'tank.wav');
        $t2 = $this->factory->getType('Танк', 'tank.png', 'tank.wav');

        $this->assertSame($t1, $t2);
    }

    public function testFactoryReturnsDifferentInstancesForDifferentNames(): void
    {
        $t1 = $this->factory->getType('Танк', 'tank.png', 'tank.wav');
        $t2 = $this->factory->getType('Піхота', 'inf.png', 'inf.wav');

        $this->assertNotSame($t1, $t2);
    }

    public function testFactoryReturnsDifferentInstancesForDifferentTexture(): void
    {
        $t1 = $this->factory->getType('Юніт', 'v1.png', 'sound.wav');
        $t2 = $this->factory->getType('Юніт', 'v2.png', 'sound.wav');

        $this->assertNotSame($t1, $t2);
    }

    public function testTypeCountTracksUniqueInstances(): void
    {
        $this->factory->getType('Танк', 'tank.png', 'tank.wav');
        $this->factory->getType('Танк', 'tank.png', 'tank.wav'); // cache
        $this->factory->getType('Піхота', 'inf.png', 'inf.wav');

        $this->assertSame(2, $this->factory->getTypeCount());
    }

    public function testUnitMoveUpdatesCoordinates(): void
    {
        $army = new Army('Тест');
        $army->addUnit(1.0, 2.0, 'Танк', 'tank.png', 'tank.wav');

        $army->move(10.0, 5.0);

        $this->assertStringContainsString('(11, 7)', $army->render());
    }
}
