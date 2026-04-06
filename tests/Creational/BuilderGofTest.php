<?php

namespace Tests\Creational;

use App\Patterns\Creational\BuilderGof\PizzaBuilder;
use PHPUnit\Framework\TestCase;

class BuilderGofTest extends TestCase
{
    private PizzaBuilder $builder;

    protected function setUp(): void
    {
        $this->builder = new PizzaBuilder();
    }

    public function testSetSize(): void
    {
        $pizza = $this->builder->setSize('Велика')->getPizza();
        $this->assertSame('Велика', $pizza->getSize());
    }

    public function testSetDough(): void
    {
        $pizza = $this->builder->setDough('Тонке')->getPizza();
        $this->assertSame('Тонке', $pizza->getDough());
    }

    public function testSetSauce(): void
    {
        $pizza = $this->builder->setSauce('Томатний')->getPizza();
        $this->assertSame('Томатний', $pizza->getSauce());
    }

    public function testAddTopping(): void
    {
        $pizza = $this->builder
            ->addTopping('Сир')
            ->addTopping('Бекон')
            ->getPizza();

        $this->assertSame(['Сир', 'Бекон'], $pizza->getToppings());
    }

    public function testFluentInterface(): void
    {
        $pizza = $this->builder
            ->setSize('Велика')
            ->setDough('Тонке')
            ->setSauce('Томатний')
            ->addTopping('Сир')
            ->addTopping('Гриби')
            ->addTopping('Морепродукти')
            ->getPizza();

        $this->assertSame('Велика', $pizza->getSize());
        $this->assertSame('Тонке', $pizza->getDough());
        $this->assertSame('Томатний', $pizza->getSauce());
        $this->assertSame(['Сир', 'Гриби', 'Морепродукти'], $pizza->getToppings());
    }

    public function testBuilderResetsAfterGetPizza(): void
    {
        $this->builder
            ->setSize('Велика')
            ->setDough('Тонке')
            ->addTopping('Сир')
            ->getPizza();

        $pizza2 = $this->builder->getPizza();

        $this->assertSame('', $pizza2->getSize());
        $this->assertSame('', $pizza2->getDough());
        $this->assertSame([], $pizza2->getToppings());
    }

    public function testPizzaToString(): void
    {
        $pizza = $this->builder
            ->setSize('Середня')
            ->setDough('Товсте')
            ->setSauce('Барбекю')
            ->addTopping('Ананас')
            ->addTopping('Бекон')
            ->getPizza();

        $expected = 'Size: Середня | Dough: Товсте | Sauce: Барбекю | Toppings: Ананас, Бекон';
        $this->assertSame($expected, (string) $pizza);
    }
}