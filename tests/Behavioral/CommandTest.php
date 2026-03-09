<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Command\AddCheeseCommand;
use App\Patterns\Behavioral\Command\AddBaconCommand;
use App\Patterns\Behavioral\Command\PizzaInterface;
use App\Patterns\Behavioral\Command\PizzaMaker;
use PHPUnit\Framework\TestCase;

class CommandTest extends TestCase
{
    public function testCommandAddsIngredient(): void
    {
        $pizza = $this->createMock(PizzaInterface::class);
        $pizza->expects($this->once())->method('addIngredient')->with('Сир');

        $command = new AddCheeseCommand($pizza);
        $command->execute();
    }

    public function testCommandRemoveIngredient(): void
    {
        $pizza = $this->createMock(PizzaInterface::class);
        $pizza->expects($this->once())->method('removeIngredient')->with('Сир');

        $command = new AddCheeseCommand($pizza);
        $command->undo();
    }

    public function testMultipleCommandsAddMultipleIngredients(): void
    {
        $pizza = $this->createMock(PizzaInterface::class);
        $expected = ['Сир', 'Бекон'];
        $pizza->expects($this->exactly(2))->method('addIngredient')
            ->willReturnCallback(function (string $ingredient) use (&$expected) {
                $this->assertSame(array_shift($expected), $ingredient);
            });

        $maker = new PizzaMaker();
        $maker->addCommand(new AddCheeseCommand($pizza));
        $maker->addCommand(new AddBaconCommand($pizza));
    }

    public function testUndoRemovesLastIngredient(): void
    {
        $pizza = $this->createMock(PizzaInterface::class);
        $pizza->expects($this->exactly(2))->method('addIngredient');
        $pizza->expects($this->once())->method('removeIngredient')->with('Бекон');

        $maker = new PizzaMaker();
        $maker->addCommand(new AddCheeseCommand($pizza));
        $maker->addCommand(new AddBaconCommand($pizza));
        $maker->undo();
    }

    public function testUndoOnEmptyHistoryDoesNothing(): void
    {
        $pizza = $this->createMock(PizzaInterface::class);
        $pizza->expects($this->never())->method('removeIngredient');

        $maker = new PizzaMaker();
        $maker->undo();
    }
}