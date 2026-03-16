<?php

namespace App\Patterns\Behavioral\Interpreter;

interface RecipeParser
{
    public function parse(string $recipe): Expression;
}
