<?php

namespace Tests\Structural;

use App\Patterns\Structural\Decorator\BaconDecorator;
use App\Patterns\Structural\Decorator\CheeseDecorator;
use App\Patterns\Structural\Decorator\MushroomsDecorator;
use App\Patterns\Structural\Decorator\PineappleDecorator;
use App\Patterns\Structural\Decorator\Pizza;
use App\Patterns\Structural\Decorator\PizzaBase;
use App\Patterns\Structural\Decorator\PizzaDecorator;
use App\Patterns\Structural\Decorator\SeafoodDecorator;
use PHPUnit\Framework\TestCase;

class DecoratorTest extends TestCase
{
    public function testPizzaBasePrice(): void
    {
        $pizza = new PizzaBase();

        $this->assertSame(99.99, $pizza->price());
    }

    public function testPizzaBaseDescription(): void
    {
        $pizza = new PizzaBase();

        $this->assertSame('Основа для піци', $pizza->description());
    }

    public function testPizzaBaseIngredients(): void
    {
        $pizza = new PizzaBase();

        $this->assertSame(['тісто', 'томатний соус'], $pizza->getIngredients());
    }

    public function testSingleDecoratorAddsDescription(): void
    {
        $pizza = new PizzaBase();
        $pizza = new CheeseDecorator($pizza);

        $this->assertSame('Основа для піци + сир', $pizza->description());
    }

    public function testSingleDecoratorAddsIngredients(): void
    {
        $pizza = new CheeseDecorator(new PizzaBase());

        $this->assertSame(['тісто', 'томатний соус', 'моцарела', 'фета', 'пармезан'], $pizza->getIngredients());
    }

    public function testMultipleDecoratorsStackPrice(): void
    {
        $pizza = new PizzaBase();
        $pizza = new CheeseDecorator($pizza);
        $pizza = new BaconDecorator($pizza);
        $pizza = new MushroomsDecorator($pizza);

        // 99.99 + 59.99 + 49.99 + 49.99 = 259.96
        $this->assertEqualsWithDelta(259.96, $pizza->price(), 0.001);
    }

    public function testMultipleDecoratorsStackDescription(): void
    {
        $pizza = new PizzaBase();
        $pizza = new CheeseDecorator($pizza);
        $pizza = new BaconDecorator($pizza);

        $this->assertSame('Основа для піци + сир + бекон', $pizza->description());
    }

    public function testMultipleDecoratorsStackIngredients(): void
    {
        $pizza = new PizzaBase();
        $pizza = new SeafoodDecorator($pizza);
        $pizza = new PineappleDecorator($pizza);

        $this->assertSame(
            ['тісто', 'томатний соус', 'креветки', 'мідії', 'кальмари', 'ананаси'],
            $pizza->getIngredients()
        );
    }

    public function testOrderOfDecoratorsDoesNotAffectPrice(): void
    {
        $pizza1 = new BaconDecorator(new CheeseDecorator(new PizzaBase()));
        $pizza2 = new CheeseDecorator(new BaconDecorator(new PizzaBase()));

        $this->assertSame($pizza1->price(), $pizza2->price());
    }

    public function testAllDecoratorsImplementPizzaInterface(): void
    {
        $base = new PizzaBase();

        $this->assertInstanceOf(Pizza::class, new CheeseDecorator($base));
        $this->assertInstanceOf(Pizza::class, new BaconDecorator($base));
        $this->assertInstanceOf(Pizza::class, new MushroomsDecorator($base));
        $this->assertInstanceOf(Pizza::class, new SeafoodDecorator($base));
        $this->assertInstanceOf(Pizza::class, new PineappleDecorator($base));
    }

    public function testAllDecoratorsExtendPizzaDecorator(): void
    {
        $base = new PizzaBase();

        $this->assertInstanceOf(PizzaDecorator::class, new CheeseDecorator($base));
        $this->assertInstanceOf(PizzaDecorator::class, new BaconDecorator($base));
        $this->assertInstanceOf(PizzaDecorator::class, new MushroomsDecorator($base));
        $this->assertInstanceOf(PizzaDecorator::class, new SeafoodDecorator($base));
        $this->assertInstanceOf(PizzaDecorator::class, new PineappleDecorator($base));
    }
}