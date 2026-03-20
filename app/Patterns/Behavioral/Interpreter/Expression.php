<?php

namespace App\Patterns\Behavioral\Interpreter;

interface Expression
{
    public function interpret(RecipeContext $context): void;
}
