<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;


class AbstractHandler implements Handler
{
    private ?Handler $next = null;

    public function setNext(Handler $handler): Handler
    {
        $this->next = $handler;
        return $handler;
    }

    public function handle(array $request): ?string
    {
        if ($this->next !== null) {
            return $this->next->handle($request);
        }

        throw new \RuntimeException(
            "Запит не оброблено: '{$request['issue']}' (рівень небезпеки: {$request['level']})"
        );
    }
}
