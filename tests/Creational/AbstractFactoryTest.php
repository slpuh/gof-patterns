<?php

namespace Tests\Creational;

use App\Patterns\Creational\AbstractFactory\AmericanLunch;
use App\Patterns\Creational\AbstractFactory\Demo;
use App\Patterns\Creational\AbstractFactory\JapanLunch;
use App\Patterns\Creational\AbstractFactory\UkrainianLunch;
use App\Patterns\Creational\AbstractFactory\FirstCourseInterface;
use App\Patterns\Creational\AbstractFactory\SecondDishInterface;
use App\Patterns\Creational\AbstractFactory\FinalCourseInterface;
use PHPUnit\Framework\TestCase;

class AbstractFactoryTest extends TestCase
{
    public function testUkrainianLunchCreatesCorrectProducts(): void
    {
        $lunch = new UkrainianLunch();

        $this->assertInstanceOf(FirstCourseInterface::class, $lunch->createFirstCourse());
        $this->assertInstanceOf(SecondDishInterface::class, $lunch->createSecondDish());
        $this->assertInstanceOf(FinalCourseInterface::class, $lunch->createDessert());
    }

    public function testAmericanLunchCreatesCorrectProducts(): void
    {
        $lunch = new AmericanLunch();

        $this->assertInstanceOf(FirstCourseInterface::class, $lunch->createFirstCourse());
        $this->assertInstanceOf(SecondDishInterface::class, $lunch->createSecondDish());
        $this->assertInstanceOf(FinalCourseInterface::class, $lunch->createDessert());
    }

    public function testJapanLunchCreatesCorrectProducts(): void
    {
        $lunch = new JapanLunch();

        $this->assertInstanceOf(FirstCourseInterface::class, $lunch->createFirstCourse());
        $this->assertInstanceOf(SecondDishInterface::class, $lunch->createSecondDish());
        $this->assertInstanceOf(FinalCourseInterface::class, $lunch->createDessert());
    }

    public function testDemoReturnsNonEmptyArray(): void
    {
        $output = Demo::run();

        $this->assertIsArray($output);
        $this->assertNotEmpty($output);
    }
}