<?php

namespace App\Patterns\Creational\FactoryMethod;

interface DishInterface
{
    public function prepare(): string;
    public function bake(int $temperature, int $time): string;
    public function serve(): string;
}