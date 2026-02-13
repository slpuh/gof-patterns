<?php

namespace App\Patterns\Creational\FactoryMethod;

abstract class Oven
{
    protected int $temperature = 180;
    protected int $time = 30;

    abstract protected function createDish(string $parameter): DishInterface;

    public function cook(string $parameter): string
    {
        $result = "START\n\n";
        $dish = $this->createDish($parameter);
        $result .= "1: Підготовка блюда\n";
        $result .= $dish->prepare() . "\n\n";
        $result .= "2: Розігрів печі\n";
        $result .= "Температура {$this->temperature}°C\n\n";
        $result .= "3: Випікання\n";
        $result .= $dish->bake($this->temperature, $this->time) . "\n\n";
        $result .= "4: Подача блюда\n";
        $result .= $dish->serve() . "\n\n";
        $result .= "DONE\n";
        return $result;
    }

    public function setTemperature(int $temp): void
    {
        $this->temperature = $temp;
    }

    public function setTime(int $time): void
    {
        $this->time = $time;
    }
}