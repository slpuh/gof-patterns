<?php

namespace App\Patterns\Behavioral\Mediator;

interface ClientInterface
{
    public function getName(): string;
    public function receive(string $message): void;
    public function getMessages(): array;
}