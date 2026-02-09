<?php

namespace App\Patterns\Creational\FactoryMethod;

class Pizza implements DishInterface
{
    private string $type;

    public function __construct(string $type = "Margherita")
    {
        $this->type = $type;
    }

    public function prepare(): string
    {
        return " - Змішуємо інгредієнти для основи піци {$this->type}\n" .
            " - Розкочуємо тісто\n" .
            " - Формуємо основу\n" .
            " - Додаємо начинку";
    }

    public function bake(int $temperature, int $time): string
    {
        return "Випікаємо піцу при {$temperature}°C протягом {$time} хвилин";
    }

    public function serve(): string
    {
        return "Піца {$this->type} готова! Нарізаємо на шматочки";
    }
}