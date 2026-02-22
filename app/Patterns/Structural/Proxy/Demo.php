<?php

namespace App\Patterns\Structural\Proxy;

use App\Patterns\Structural\Facade\CalculatorFacade;
use SoapFault;

class Demo
{
    private const SOAP_URL = 'http://www.dneonline.com/calculator.asmx?WSDL';

    /**
     * @throws SoapFault
     */
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Proxy Pattern Demo ===\n";
        $output[] = str_repeat('-', 40) . "\n";

        $proxy = new SoapProxy(self::SOAP_URL);
        $calculator = new CalculatorFacade($proxy);

        $a = 15;
        $b = 3;

        $cache = fn(string $m, array $p) => $proxy->isCached($m, $p) ? '[CACHE]' : '[SOAP]';

        $output[] = "Виклик: \$calculator->add({$a}, {$b})\n";
        $output[] = $cache('Add', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->add($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->add({$a}, {$b}) (повторний)\n";
        $output[] = $cache('Add', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->add($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->subtract({$a}, {$b})\n";
        $output[] = $cache('Subtract', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->subtract($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->multiply({$a}, {$b})\n";
        $output[] = $cache('Multiply', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->multiply($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->divide({$a}, {$b})\n";
        $output[] = $cache('Divide', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->divide($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        $output[] = "Виклик: \$calculator->divide({$a}, {$b}) (повторний)\n";
        $output[] = $cache('Divide', ['intA' => $a, 'intB' => $b]) . " Результат: " . $calculator->divide($a, $b) . "\n";
        $output[] = str_repeat('-', 40) . "\n";

        return $output;
    }
}