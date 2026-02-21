<?php

namespace App\Patterns\Structural\Facade;

use App\Patterns\Structural\Proxy\SoapInterface;
use InvalidArgumentException;
use SoapFault;

class CalculatorFacade
{
    private const SOAP_URL = 'http://www.dneonline.com/calculator.asmx?WSDL';
    private SoapInterface $connection;

    public function __construct(?SoapInterface $connection = null)
    {
        $this->connection = $connection ?? new Soap(self::SOAP_URL);
    }

    /**
     * @throws SoapFault
     */
    public function add(int $a, int $b): int
    {
        return $this->connection->call('Add', [
            'intA' => $a,
            'intB' => $b,
        ]);
    }

    /**
     *
     * @throws SoapFault
     */
    public function subtract(int $a, int $b): int
    {
        return $this->connection->call('Subtract', [
            'intA' => $a,
            'intB' => $b,
        ]);
    }

    /**
     * @throws SoapFault
     */
    public function multiply(int $a, int $b): int
    {
        return $this->connection->call('Multiply', [
            'intA' => $a,
            'intB' => $b,
        ]);
    }

    /**
     * @throws SoapFault
     */
    public function divide(int $a, int $b): float
    {
        if ($b === 0) {
            throw new InvalidArgumentException('Ділення на нуль');
        }
        return $this->connection->call('Divide', [
            'intA' => $a,
            'intB' => $b,
        ]);
    }
}