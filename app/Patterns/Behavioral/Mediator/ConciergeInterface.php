<?php

namespace App\Patterns\Behavioral\Mediator;

interface ConciergeInterface
{
    public function request(ClientInterface $client, ServiceName $service, array $details = []): void;
    public function notify(ClientInterface $client, string $message): void;
}