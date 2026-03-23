<?php

namespace App\Patterns\Behavioral\Mediator;

class Demo
{
    public static function run(): array
    {
        $output = [];
        $output[] = "=== Mediator Pattern Demo ===\n";

        $concierge = new ConciergeMediator();
        $concierge
            ->addService(ServiceName::Flowers, new FlowerService())
            ->addService(ServiceName::Taxi, new TaxiService())
            ->addService(ServiceName::Handyman, new HandymanService());

        $ivan = new Client('Іван');
        $olena = new Client('Олена');

        $request = function (Client $client, ServiceName $service, array $details) use ($concierge, &$output): void {
            $before = count($client->getMessages());
            $output[] = "{$client->getName()} замовляє: {$service->value}";
            $client->requestService($service, $concierge, $details);
            foreach (array_slice($client->getMessages(), $before) as $message) {
                $output[] = "→ {$message}";
            }
        };

        $request($ivan, ServiceName::Taxi, ['destination' => 'залізничний вокзал']);
        $request($olena, ServiceName::Flowers, ['address' => 'вул. Незалежності, 1']);
        $request($ivan, ServiceName::Handyman, ['task' => 'замінити кран']);
        $request($olena, ServiceName::Taxi, ['destination' => 'оперний театр']);

        return $output;
    }
}

