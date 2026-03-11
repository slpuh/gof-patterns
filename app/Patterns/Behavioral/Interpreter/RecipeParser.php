<?php

namespace App\Patterns\Behavioral\Interpreter;

interface RecipeParser
{
    /** @return Expression[] */
    public function parse(string $recipe): array;
}