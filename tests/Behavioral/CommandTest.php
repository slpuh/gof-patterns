<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Command\AddCheeseCommand;
use App\Patterns\Behavioral\Command\AddBaconCommand;
use App\Patterns\Behavioral\Command\Pizza;
use App\Patterns\Behavioral\Command\PizzaMaker;
use PHPUnit\Framework\TestCase;

class CommandTest extends TestCase
{
    private Pizza $pizza;
    private PizzaMaker $maker;

    protected function setUp(): void
    {
        $this->pizza = new Pizza();
        $this->maker = new PizzaMaker();
    }

    public function testCommandAddsIngredient(): void
    {
        $this->maker->addCommand(new AddCheeseCommand($this->pizza));

        $this->assertContains('Сир', $this->pizza->getIngredients());
    }

    public function testMultipleCommandsAddMultipleIngredients(): void
    {
        $this->maker->addCommand(new AddCheeseCommand($this->pizza));
        $this->maker->addCommand(new AddBaconCommand($this->pizza));

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Сир', $ingredients);
        $this->assertContains('Бекон', $ingredients);
    }

    public function testUndoRemovesLastIngredient(): void
    {
        $this->maker->addCommand(new AddCheeseCommand($this->pizza));
        $this->maker->addCommand(new AddBaconCommand($this->pizza));

        $this->maker->undo();

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Сир', $ingredients);
        $this->assertNotContains('Бекон', $ingredients);
    }

    public function testUndoOnEmptyHistoryDoesNothing(): void
    {
        $this->maker->undo();

        $this->assertEmpty($this->pizza->getIngredients());
    }
}