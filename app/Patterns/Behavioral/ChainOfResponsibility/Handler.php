<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;

interface Handler
{
    public function setNext(Handler $handler): Handler;
    public function handle(array $request): ?string;
}
