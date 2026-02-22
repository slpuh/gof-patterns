<?php

namespace App\Patterns\Structural\Facade;

use App\Patterns\Structural\Proxy\SoapInterface;
use BadMethodCallException;
use SoapClient;
use SoapFault;

class Soap implements SoapInterface
{
    private SoapClient $client;

    /**
     * @throws SoapFault
     */
    public function __construct(string $wsdl, ?SoapClient $client = null)
    {
        $this->client = $client ?? new SoapClient($wsdl);
    }

    /**
     * @throws SoapFault
     * @throws BadMethodCallException
     */
    public function call(string $method, array $params): mixed
    {
        $available = $this->getAvailableMethods();

        if (!in_array($method, $available, true)) {
            throw new BadMethodCallException(
                "SOAP method '{$method}' is not available. Available: " . implode(', ', $available)
            );
        }

        $response = $this->client->__soapCall($method, [$params]);

        $resultKey = $method . 'Result';
        return $response->$resultKey;
    }

    /**
     * @return list<string>
     */
    private function getAvailableMethods(): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn(string $fn) => preg_match('/\b(\w+)\s*\(/', $fn, $m) ? $m[1] : null,
            $this->client->__getFunctions() ?? []
        ))));
    }
}