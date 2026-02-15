<?php

namespace Tests\Creational;

use App\Patterns\Creational\BuilderV2\Pizza;
use App\Patterns\Creational\BuilderV2\PizzaBuilder;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class BuilderV2Test extends TestCase
{
    public function testBuildPizzaWithAllFields(): void
    {
        $pizza = Pizza::builder()
            ->makeBase('Тонке', 'Маленька')
            ->addSauce('Томатний')
            ->addToppings(['Сир', 'Бекон'])
            ->build();

        $this->assertStringContainsString('Маленька', (string) $pizza);
        $this->assertStringContainsString('Тонке', (string) $pizza);
        $this->assertStringContainsString('Томатний', (string) $pizza);
        $this->assertStringContainsString('Сир', (string) $pizza);
        $this->assertStringContainsString('Бекон', (string) $pizza);
    }

    public function testBuilderReturnsFluentInterface(): void
    {
        $builder = Pizza::builder();

        $this->assertSame($builder, $builder->makeBase('Тонке', 'Маленька'));
        $this->assertSame($builder, $builder->addSauce('Томатний'));
        $this->assertSame($builder, $builder->addToppings(['Сир']));
    }

    public function testBuildFailsWithoutBase(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Pizza::builder()
            ->addSauce('Томатний')
            ->addToppings(['Сир'])
            ->build();
    }

    public function testBuildFailsWithInvalidSize(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Pizza::builder()
            ->makeBase('Тонке', 'Гігантська')
            ->addSauce('Томатний')
            ->addToppings(['Сир'])
            ->build();
    }

    public function testBuildFailsWithoutSauce(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Pizza::builder()
            ->makeBase('Тонке', 'Маленька')
            ->addToppings(['Сир'])
            ->build();
    }

    public function testBuildFailsWithoutToppings(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Pizza::builder()
            ->makeBase('Тонке', 'Маленька')
            ->addSauce('Томатний')
            ->build();
    }

    public function testBuildFailsWithEmptyToppings(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Pizza::builder()
            ->makeBase('Тонке', 'Маленька')
            ->addSauce('Томатний')
            ->addToppings([])
            ->build();
    }
}