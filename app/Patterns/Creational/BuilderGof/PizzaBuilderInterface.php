<?php

namespace App\Patterns\Creational\BuilderGof;

interface PizzaBuilderInterface
{
    public function setDough(string $dough): PizzaBuilderInterface;
    public function setSauce(string $sauce): PizzaBuilderInterface;
    public function setSize(string $size): PizzaBuilderInterface;
    public function addTopping(string $topping): PizzaBuilderInterface;
    public function getPizza(): Pizza;
}