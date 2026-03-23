<?php

namespace App\Patterns\Behavioral\Mediator;

class ConciergeMediator implements ConciergeInterface
{
    /** @var ServiceInterface[] */
    private array $services = [];

    public function addService(ServiceName $name, ServiceInterface $service): self
    {
        $this->services[$name->value] = $service;
        return $this;
    }

    public function request(ClientInterface $client, ServiceName $service, array $details = []): void
    {
        $serviceName = $service->value;

        if (!isset($this->services[$serviceName])) {
            $this->notify($client, "На жаль, послуга «{$serviceName}» недоступна.");
            return;
        }

        $result = $this->services[$serviceName]->execute($details);
        $this->notify($client, $result);
    }

    public function notify(ClientInterface $client, string $message): void
    {
        $client->receive($message);
    }
}