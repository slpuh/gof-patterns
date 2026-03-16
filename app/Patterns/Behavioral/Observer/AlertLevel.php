<?php

namespace App\Patterns\Behavioral\Observer;

enum AlertLevel: string
{
    case Yellow = 'Yellow';
    case Orange = 'Orange';
    case Red = 'Red';

    public function label(): string
    {
        return match ($this) {
            self::Yellow => 'Жовтий — можливий шторм',
            self::Orange => 'Помаранчевий — сильний шторм',
            self::Red => 'Червоний — надзвичайна ситуація',
        };
    }
}
