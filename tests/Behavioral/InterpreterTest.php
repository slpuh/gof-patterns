<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Command\Pizza;
use App\Patterns\Behavioral\Command\PizzaMaker;
use App\Patterns\Behavioral\Interpreter\RecipeContext;
use App\Patterns\Behavioral\Interpreter\CommaSeparatedRecipeParser;
use PHPUnit\Framework\TestCase;

class InterpreterTest extends TestCase
{
    private Pizza $pizza;
    private PizzaMaker $maker;
    private RecipeContext $context;
    private CommaSeparatedRecipeParser $parser;

    protected function setUp(): void
    {
        $this->pizza = new Pizza();
        $this->maker = new PizzaMaker();
        $this->context = new RecipeContext($this->pizza, $this->maker);
        $this->parser = new CommaSeparatedRecipeParser();
    }

    public function testParsesRecipeStringIntoIngredients(): void
    {
        $expressions = $this->parser->parse("Сир, Бекон, Гриби");

        foreach ($expressions as $expression) {
            $expression->interpret($this->context);
        }

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Сир', $ingredients);
        $this->assertContains('Бекон', $ingredients);
        $this->assertContains('Гриби', $ingredients);
    }

    public function testParsedCommandsCanBeUndone(): void
    {
        $expressions = $this->parser->parse("Сир, Бекон");

        foreach ($expressions as $expression) {
            $expression->interpret($this->context);
        }

        $this->maker->undo();

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Сир', $ingredients);
        $this->assertNotContains('Бекон', $ingredients);
    }

    public function testEmptyRecipeProducesNoIngredients(): void
    {
        $expressions = $this->parser->parse("");

        foreach ($expressions as $expression) {
            $expression->interpret($this->context);
        }

        $this->assertEmpty($this->pizza->getIngredients());
    }

    public function testTrimsWhitespaceAroundIngredients(): void
    {
        $expressions = $this->parser->parse("  Сир  ,  Бекон  ");

        foreach ($expressions as $expression) {
            $expression->interpret($this->context);
        }

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Сир', $ingredients);
        $this->assertContains('Бекон', $ingredients);
    }
}