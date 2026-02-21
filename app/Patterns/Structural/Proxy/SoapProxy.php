<?php

namespace App\Patterns\Structural\Proxy;

use App\Patterns\Structural\Facade\Soap;
use SoapFault;

class SoapProxy implements SoapInterface
{
    private array $cache = [];

    public function __construct(
        private readonly string $wsdl,
        private ?SoapInterface $soap = null
    ) {}

    /**
     * @throws SoapFault
     */
    public function call(string $method, array $params): mixed
    {
        $cacheKey = md5(serialize([$method, $params]));

        if (array_key_exists($cacheKey, $this->cache)) {
            return $this->cache[$cacheKey];
        }

        $this->soap ??= new Soap($this->wsdl);
        $result = $this->soap->call($method, $params);
        $this->cache[$cacheKey] = $result;
        return $result;
    }

    public function isCached(string $method, array $params): bool
    {
        return array_key_exists(md5(serialize([$method, $params])), $this->cache);
    }
}
