<?php

namespace App\Patterns\Behavioral\Interpreter;

use App\Patterns\Behavioral\Command\PizzaInterface;
use App\Patterns\Behavioral\Command\PizzaMaker;

readonly class RecipeContext
{
    public function __construct(
        public PizzaInterface $pizza,
        public PizzaMaker $maker
    ) {}
}
