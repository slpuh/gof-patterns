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
        $recipe = $this->parser->parse("Моцарела, Бекон, Гриби");
        $recipe->interpret($this->context);

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Моцарела', $ingredients);
        $this->assertContains('Бекон', $ingredients);
        $this->assertContains('Гриби', $ingredients);
    }

    public function testParsedCommandsCanBeUndone(): void
    {
        $recipe = $this->parser->parse("Моцарела, Бекон");
        $recipe->interpret($this->context);

        $this->maker->undo();

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Моцарела', $ingredients);
        $this->assertNotContains('Бекон', $ingredients);
    }

    public function testEmptyRecipeThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->parser->parse("");
    }

    public function testTrimsWhitespaceAroundIngredients(): void
    {
        $recipe = $this->parser->parse("  Моцарела  ,  Бекон  ");
        $recipe->interpret($this->context);

        $ingredients = $this->pizza->getIngredients();
        $this->assertContains('Моцарела', $ingredients);
        $this->assertContains('Бекон', $ingredients);
    }

    public function testInvalidIngredientThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->parser->parse("Моцарела, 123, Бекон");
    }

    public function testDuplicateIngredientThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $recipe = $this->parser->parse("Моцарела, Бекон, Моцарела");
        $recipe->interpret($this->context);
    }

    public function testUnknownIngredientThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->parser->parse("Моцарела, Шоколад");
    }

    public function testDoubleSauceThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $recipe = $this->parser->parse("Томатний соус, Вершковий соус");
        $recipe->interpret($this->context);
    }

    public function testSauceIsRecognizedAndTracked(): void
    {
        $recipe = $this->parser->parse("Томатний соус, Моцарела");
        $recipe->interpret($this->context);

        $this->assertTrue($this->context->hasSauce());
        $this->assertContains('Томатний соус', $this->pizza->getIngredients());
        $this->assertContains('Моцарела', $this->pizza->getIngredients());
    }
}
