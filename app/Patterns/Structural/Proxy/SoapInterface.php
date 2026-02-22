<?php

namespace App\Patterns\Structural\Proxy;

interface SoapInterface
{
    public function call(string $method, array $params): mixed;
}