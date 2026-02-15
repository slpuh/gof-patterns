<?php

namespace Tests\Structural;

use App\Patterns\Structural\Adapter\AdapteePrinter;
use App\Patterns\Structural\Adapter\AdapterPrinter;
use App\Patterns\Structural\Adapter\Printer;
use PHPUnit\Framework\TestCase;

class AdapterTest extends TestCase
{
    public function testPrinter(): void
    {
        $printer = new Printer();
        $result = $printer->print('Title', 'Content');

        $this->assertSame("<b>Title</b>\n\nContent", $result);
    }

    public function testAdapteePrinterHasNonEnglishInterface(): void
    {
        $adaptee = new AdapteePrinter();
        $result = $adaptee->друкувати('Title', 'Content');

        $this->assertSame("<h1>Title</h1>\n<p>Content</p>", $result);
    }

    public function testAdapterPrinterAdaptsAdaptee(): void
    {
        $adapter = new AdapterPrinter(new AdapteePrinter());
        $result = $adapter->print('Title', 'Content');

        $this->assertSame("<h1>Title</h1>\n<p>Content</p>", $result);
    }

    public function testAdapterProducesSameOutputAsDirectAdapteeCall(): void
    {
        $adaptee = new AdapteePrinter();
        $adapter = new AdapterPrinter($adaptee);

        $direct = $adaptee->друкувати('Hello', 'World');
        $adapted = $adapter->print('Hello', 'World');

        $this->assertSame($direct, $adapted);
    }
}