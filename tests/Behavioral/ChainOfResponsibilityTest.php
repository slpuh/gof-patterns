<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\ChainOfResponsibility\AmbulanceHandler;
use App\Patterns\Behavioral\ChainOfResponsibility\FireHandler;
use App\Patterns\Behavioral\ChainOfResponsibility\PoliceHandler;
use PHPUnit\Framework\TestCase;

class ChainOfResponsibilityTest extends TestCase
{
    private PoliceHandler $chain;

    protected function setUp(): void
    {
        $police    = new PoliceHandler();
        $fire      = new FireHandler();
        $ambulance = new AmbulanceHandler();

        $police->setNext($fire)->setNext($ambulance);

        $this->chain = $police;
    }

    public function testPoliceHandlesCrime(): void
    {
        $result = $this->chain->handle(['issue' => 'crime', 'level' => 2]);

        $this->assertStringContainsString('Поліція', $result);
        $this->assertStringContainsString('2', $result);
    }

    public function testFireHandlesFire(): void
    {
        $result = $this->chain->handle(['issue' => 'fire', 'level' => 3]);

        $this->assertStringContainsString('Пожежна служба', $result);
        $this->assertStringContainsString('3', $result);
    }

    public function testAmbulanceHandlesMedical(): void
    {
        $result = $this->chain->handle(['issue' => 'medical', 'level' => 1]);

        $this->assertStringContainsString('Швидка допомога', $result);
        $this->assertStringContainsString('1', $result);
    }

    public function testUnknownRequestThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);

        $this->chain->handle(['issue' => 'flood', 'level' => 5]);
    }

    public function testRequestPassesThroughChain(): void
    {
        $police = new PoliceHandler();
        $fire   = new FireHandler();
        $police->setNext($fire);

        $result = $police->handle(['issue' => 'fire', 'level' => 1]);

        $this->assertStringContainsString('Пожежна служба', $result);
    }
}
