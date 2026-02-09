<?php

namespace Tests\Creational;

use App\Patterns\Creational\FactoryMethod\CakeOven;
use App\Patterns\Creational\FactoryMethod\GooseOven;
use App\Patterns\Creational\FactoryMethod\PizzaOven;
use PHPUnit\Framework\TestCase;

class FactoryMethodTest extends TestCase
{
    public function testPizzaOvenCooksSuccessfully(): void
    {
        $oven = new PizzaOven();
        $result = $oven->cook('Margherita');

        $this->assertStringContainsString('Margherita', $result);
        $this->assertStringContainsString('250°C', $result);
        $this->assertStringContainsString('15 хвилин', $result);
    }

    public function testCakeOvenCooksSuccessfully(): void
    {
        $oven = new CakeOven();
        $result = $oven->cook('Chocolate');

        $this->assertStringContainsString('Chocolate', $result);
        $this->assertStringContainsString('180°C', $result);
        $this->assertStringContainsString('30 хвилин', $result);
    }

    public function testGooseOvenCooksSuccessfully(): void
    {
        $oven = new GooseOven();
        $result = $oven->cook('Christmas');

        $this->assertStringContainsString('Christmas', $result);
        $this->assertStringContainsString('180°C', $result);
        $this->assertStringContainsString('60 хвилин', $result);
    }

    public function testEachOvenCreatesCorrectDish(): void
    {
        $pizzaResult = (new PizzaOven())->cook('Test');
        $cakeResult = (new CakeOven())->cook('Test');
        $gooseResult = (new GooseOven())->cook('Test');

        $this->assertStringContainsString('піц', $pizzaResult);
        $this->assertStringContainsString('торт', $cakeResult);
        $this->assertStringContainsString('гусак', $gooseResult);
    }
}
