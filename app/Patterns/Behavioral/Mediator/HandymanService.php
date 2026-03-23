<?php

namespace App\Patterns\Behavioral\Mediator;

class HandymanService implements ServiceInterface
{
    /**
     * @param array{task: string} $details
     */
    public function execute(array $details): string
    {
        $task = $details['task'] ?? 'завдання не вказано';
        return "Майстер прийде та виконає: $task";
    }
}