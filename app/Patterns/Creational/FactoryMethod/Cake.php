<?php

namespace App\Patterns\Creational\FactoryMethod;

class Cake implements DishInterface
{
    private string $type;

    public function __construct(string $type = "Chocolate")
    {
        $this->type = $type;
    }

    public function prepare(): string
    {
        return " - Готуємо торт {$this->type}\n" .
            " - Робимо тісто\n" .
            " - Заливаємо в форму";
    }

    public function bake(int $temperature, int $time): string
    {
        return "Випікаємо торт при {$temperature}°C протягом {$time} хвилин";
    }

    public function serve(): string
    {
        return "Торт {$this->type} готовий!\n" .
            " - Даємо охолонути\n" .
            " - Нарізаємо коржі\n" .
            " - Намащуємо кремом\n" .
            " - Збираємо та прикрашаємо глазур'ю";
    }
}