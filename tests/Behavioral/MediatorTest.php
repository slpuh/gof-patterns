<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Mediator\Client;
use App\Patterns\Behavioral\Mediator\ConciergeMediator;
use App\Patterns\Behavioral\Mediator\FlowerService;
use App\Patterns\Behavioral\Mediator\HandymanService;
use App\Patterns\Behavioral\Mediator\ServiceName;
use App\Patterns\Behavioral\Mediator\TaxiService;
use PHPUnit\Framework\TestCase;

class MediatorTest extends TestCase
{
    private ConciergeMediator $concierge;
    private Client $client;

    protected function setUp(): void
    {
        $this->concierge = new ConciergeMediator();
        $this->concierge
            ->addService(ServiceName::Flowers, new FlowerService())
            ->addService(ServiceName::Taxi, new TaxiService())
            ->addService(ServiceName::Handyman, new HandymanService());

        $this->client = new Client('Олена');
    }

    public function testFlowerServiceNotifiesClient(): void
    {
        $this->client->requestService(
            ServiceName::Flowers,
            $this->concierge,
            ['address' => 'вул. Садова, 5']
        );

        $this->assertContains('Квіти доставлено на адресу: вул. Садова, 5', $this->client->getMessages());
    }

    public function testTaxiServiceNotifiesClient(): void
    {
        $this->client->requestService(
            ServiceName::Taxi,
            $this->concierge,
            ['destination' => 'вокзал']
        );

        $this->assertContains('Таксі подано, їдемо до: вокзал', $this->client->getMessages());
    }

    public function testHandymanServiceNotifiesClient(): void
    {
        $this->client->requestService(
            ServiceName::Handyman,
            $this->concierge,
            ['task' => 'полагодити двері']
        );

        $this->assertContains('Майстер прийде та виконає: полагодити двері', $this->client->getMessages());
    }

    public function testServiceWithoutDetailsUsesFallback(): void
    {
        $this->client->requestService(ServiceName::Flowers, $this->concierge);

        $this->assertContains('Квіти доставлено на адресу: адресу не вказано', $this->client->getMessages());
    }

    public function testUnavailableServiceNotifiesClient(): void
    {
        $concierge = new ConciergeMediator();
        $this->client->requestService(ServiceName::Taxi, $concierge);
        $this->assertStringContainsString('недоступна', $this->client->getMessages()[0]);
    }
}