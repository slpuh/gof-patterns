<?php

namespace Tests\Structural;

use App\Patterns\Structural\Facade\CalculatorFacade;
use App\Patterns\Structural\Facade\Soap;
use BadMethodCallException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SoapClient;
use SoapFault;

class FacadeTest extends TestCase
{
    private Soap $soap;
    private CalculatorFacade $calculator;

    protected function setUp(): void
    {
        $this->soap = $this->createMock(Soap::class);
        $this->calculator = new CalculatorFacade($this->soap);
    }

    /**
     * @throws SoapFault
     */
    public function testAdd(): void
    {
        $this->soap
            ->expects($this->once())
            ->method('call')
            ->with('Add', ['intA' => 5, 'intB' => 3])
            ->willReturn(8);

        $this->assertSame(8, $this->calculator->add(5, 3));
    }

    /**
     * @throws SoapFault
     */
    public function testSubtract(): void
    {
        $this->soap
            ->expects($this->once())
            ->method('call')
            ->with('Subtract', ['intA' => 10, 'intB' => 4])
            ->willReturn(6);

        $this->assertSame(6, $this->calculator->subtract(10, 4));
    }

    /**
     * @throws SoapFault
     */
    public function testMultiply(): void
    {
        $this->soap
            ->expects($this->once())
            ->method('call')
            ->with('Multiply', ['intA' => 3, 'intB' => 7])
            ->willReturn(21);

        $this->assertSame(21, $this->calculator->multiply(3, 7));
    }

    /**
     * @throws SoapFault
     */
    public function testDivide(): void
    {
        $this->soap
            ->expects($this->once())
            ->method('call')
            ->with('Divide', ['intA' => 10, 'intB' => 2])
            ->willReturn(5.0);

        $this->assertSame(5.0, $this->calculator->divide(10, 2));
    }

    /**
     * @throws SoapFault
     */
    public function testDivideByZeroThrowsException(): void
    {
        $this->soap->expects($this->never())->method('call');

        $this->expectException(InvalidArgumentException::class);
        $this->calculator->divide(10, 0);
    }

    /**
     * @throws SoapFault
     */
    private function makeSoapWithClient(mixed $response = null): Soap
    {
        $functions = ['int Add(int $intA, int $intB)'];
        $client = $this->createMock(SoapClient::class);

        $client->method('__getFunctions')->willReturn($functions);

        if ($response !== null) {
            $client->method('__soapCall')->willReturn($response);
        }

        return new Soap('', $client);
    }

    /**
     * @throws SoapFault
     */
    public function testSoapCallsAvailableMethod(): void
    {
        $response = new \stdClass();
        $response->AddResult = 8;

        $soap = $this->makeSoapWithClient(
            $response
        );

        $this->assertSame(8, $soap->call('Add', ['intA' => 5, 'intB' => 3]));
    }
}
