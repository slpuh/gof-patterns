<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Visitor\Base;
use App\Patterns\Behavioral\Visitor\CalculatePriceVisitor;
use App\Patterns\Behavioral\Visitor\Pizza;
use App\Patterns\Behavioral\Visitor\PizzaVisitor;
use App\Patterns\Behavioral\Visitor\Sauce;
use App\Patterns\Behavioral\Visitor\Toppings;
use PHPUnit\Framework\TestCase;

class VisitorTest extends TestCase
{
    private Pizza $pizza;

    protected function setUp(): void
    {
        $this->pizza = new Pizza('Маргарита', 'Велика', [
            new Base('Тісто', 90.0),
            new Sauce('Томатний', 20.0),
            new Toppings(['Сир'], 70.0),
        ]);
    }

    public function testCalculatesTotalPrice(): void
    {
        $visitor = new CalculatePriceVisitor();
        $this->pizza->accept($visitor);

        $this->assertSame(180.0, $visitor->getTotal());
    }

    public function testBaseCallsVisitBase(): void
    {
        $mock = $this->createMock(PizzaVisitor::class);
        $mock->expects($this->once())->method('visitBase');
        $mock->expects($this->never())->method('visitSauce');
        $mock->expects($this->never())->method('visitPizza');

        (new Base('Тісто', 90.0))->accept($mock);
    }

    public function testPizzaVisitsAllChildren(): void
    {
        $mock = $this->createMock(PizzaVisitor::class);
        $mock->expects($this->once())->method('visitPizza');
        $mock->expects($this->once())->method('visitBase');
        $mock->expects($this->once())->method('visitSauce');
        $mock->expects($this->once())->method('visitToppings');

        $this->pizza->accept($mock);
    }
}
