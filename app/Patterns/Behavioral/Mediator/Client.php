<?php

namespace App\Patterns\Behavioral\Mediator;

class Client implements ClientInterface
{
    private array $messages = [];

    public function __construct(private readonly string $name) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function requestService(ServiceName $service, ConciergeInterface $concierge, array $details = []): void
    {
        $concierge->request($this, $service, $details);
    }

    public function receive(string $message): void
    {
        $this->messages[] = $message;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }
}
