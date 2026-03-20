<?php

namespace App\Patterns\Behavioral\Interpreter;

readonly class CommaSeparatedRecipeParser implements RecipeParser
{
    private const SAUCES = [
        'томатний соус',
        'вершковий соус',
        'барбекю соус',
    ];

    private const TOPPINGS = [
        'моцарела',
        'салямі',
        'бекон',
        'гриби',
        'креветки',
        'пепероні',
        'оливки',
        'цибуля',
        'перець',
        'ананас',
    ];

    public function parse(string $recipe): Expression
    {
        $trimmed = trim($recipe);

        if ($trimmed === '') {
            throw new \InvalidArgumentException('Рядок рецепту не може бути порожнім');
        }

        $parts = array_map('trim', explode(',', $trimmed));
        $parts = array_filter($parts, fn(string $p) => $p !== '');

        if (empty($parts)) {
            throw new \InvalidArgumentException('Рецепт не містить жодного інгредієнту');
        }

        $expressions = [];
        $toppings = [];

        foreach ($parts as $part) {
            if (!preg_match('/^[\p{L}\s]+$/u', $part)) {
                throw new \InvalidArgumentException("Невалідна назва інгредієнту: \"{$part}\"");
            }

            if (!$this->isSauce($part) && !$this->isTopping($part)) {
                throw new \InvalidArgumentException("Невідомий інгредієнт: \"{$part}\"");
            }

            $ingredient = new IngredientExpression($part);

            if ($this->isSauce($part)) {
                $expressions[] = new SauceExpression($ingredient);
            } else {
                $toppings[] = $ingredient;
            }
        }

        if (!empty($toppings)) {
            $expressions[] = new ToppingsExpression($toppings);
        }

        return new RecipeExpression($expressions);
    }

    private function isSauce(string $name): bool
    {
        return in_array(mb_strtolower($name), self::SAUCES);
    }

    private function isTopping(string $name): bool
    {
        return in_array(mb_strtolower($name), self::TOPPINGS);
    }
}
