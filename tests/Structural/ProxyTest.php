<?php

namespace Tests\Structural;

use App\Patterns\Structural\Facade\CalculatorFacade;
use App\Patterns\Structural\Proxy\SoapInterface;
use App\Patterns\Structural\Proxy\SoapProxy;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SoapFault;

class ProxyTest extends TestCase
{
    /**
     * @throws SoapFault
     */
    public function testCachesResult(): void
    {
        $soap = $this->createMock(SoapInterface::class);
        $soap->expects($this->once())
            ->method('call')
            ->with('Add', ['intA' => 5, 'intB' => 3])
            ->willReturn(8);

        $proxy = new SoapProxy('', $soap);

        $result1 = $proxy->call('Add', ['intA' => 5, 'intB' => 3]);
        $result2 = $proxy->call('Add', ['intA' => 5, 'intB' => 3]);

        $this->assertSame(8, $result1);
        $this->assertSame(8, $result2);
    }

    /**
     * @throws SoapFault
     */
    public function testDifferentParamsNotCached(): void
    {
        $soap = $this->createMock(SoapInterface::class);
        $soap->expects($this->exactly(2))
            ->method('call')
            ->willReturnMap([
                ['Add', ['intA' => 5, 'intB' => 3], 8],
                ['Add', ['intA' => 2, 'intB' => 6], 8],
            ]);

        $proxy = new SoapProxy('', $soap);

        $this->assertSame(8, $proxy->call('Add', ['intA' => 5, 'intB' => 3]));
        $this->assertSame(8, $proxy->call('Add', ['intA' => 2, 'intB' => 6]));
    }

    /**
     * @throws SoapFault
     */
    public function testDifferentMethodsNotCached(): void
    {
        $soap = $this->createMock(SoapInterface::class);
        $soap->expects($this->exactly(2))
            ->method('call')
            ->willReturnMap([
                ['Add', ['intA' => 5, 'intB' => 3], 8],
                ['Multiply', ['intA' => 2, 'intB' => 4], 8],
            ]);

        $proxy = new SoapProxy('', $soap);

        $this->assertSame(8, $proxy->call('Add', ['intA' => 5, 'intB' => 3]));
        $this->assertSame(8, $proxy->call('Multiply', ['intA' => 2, 'intB' => 4]));
    }

    public function testIsCachedReturnsFalseBeforeCall(): void
    {
        $proxy = new SoapProxy('', $this->createMock(SoapInterface::class));

        $this->assertFalse($proxy->isCached('Add', ['intA' => 5, 'intB' => 3]));
    }

    /**
     * @throws SoapFault
     */
    public function testIsCachedReturnsTrueAfterCall(): void
    {
        $soap = $this->createMock(SoapInterface::class);
        $soap->method('call')->willReturn(8);

        $proxy = new SoapProxy('', $soap);
        $proxy->call('Add', ['intA' => 5, 'intB' => 3]);

        $this->assertTrue($proxy->isCached('Add', ['intA' => 5, 'intB' => 3]));
    }

    /**
     * @throws SoapFault
     */
    public function testCalculatorUsesProxy(): void
    {
        $proxy = $this->createMock(SoapInterface::class);
        $proxy->expects($this->once())
            ->method('call')
            ->with('Add', ['intA' => 5, 'intB' => 3])
            ->willReturn(8);

        $calculator = new CalculatorFacade($proxy);

        $this->assertSame(8, $calculator->add(5, 3));
    }
}