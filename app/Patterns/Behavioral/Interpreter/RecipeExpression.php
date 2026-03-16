<?php

namespace App\Patterns\Behavioral\Interpreter;


readonly class RecipeExpression implements Expression
{
    /** @param Expression[] $expressions */
    public function __construct(private array $expressions) {}

    public function interpret(RecipeContext $context): void
    {
        foreach ($this->expressions as $expression) {
            $expression->interpret($context);
        }
    }
}

