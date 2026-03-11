<?php

namespace App\Patterns\Behavioral\Interpreter;

readonly class CommaSeparatedRecipeParser implements RecipeParser
{
    /** @return Expression[] */
    public function parse(string $recipe): array
    {
        $parts = array_map('trim', explode(',', $recipe));

        return array_map(
            fn(string $ingredient) => new IngredientExpression($ingredient),
            array_filter($parts, fn(string $p) => $p !== '')
        );
    }
}