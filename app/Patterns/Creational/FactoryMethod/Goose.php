<?php

namespace App\Patterns\Creational\FactoryMethod;

class Goose implements DishInterface
{
    private string $type;

    public function __construct(string $type = "Christmas")
    {
        $this->type = $type;
    }

    public function prepare(): string
    {
        return " - Готуємо {$this->type} гусака\n" .
            " - Миємо, очищаємо\n" .
            " - Натираємо сіллю та спеціями\n" .
            " - Фаршируємо яблуками";
    }

    public function bake(int $temperature, int $time): string
    {
        return "Готуємо гусака при {$temperature}°C протягом {$time} хвилин";
    }

    public function serve(): string
    {
        return "Гусак {$this->type} готовий! Подаємо до столу";
    }
}