<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\State\InvalidOvenStateException;
use App\Patterns\Behavioral\State\Oven;
use PHPUnit\Framework\TestCase;

class StateTest extends TestCase
{
    private Oven $oven;

    protected function setUp(): void
    {
        $this->oven = new Oven();
    }

    public function testBakeInColdStateThrowsException(): void
    {
        $this->expectException(InvalidOvenStateException::class);
        $this->oven->bake();
    }

    public function testColdToReadyAllowsBake(): void
    {
        $this->oven->ready();
        self::assertEquals('Піца готується.', $this->oven->bake());
    }

    public function testReadyToOverheatingForbidsBake(): void
    {
        $this->oven->ready();
        $this->oven->overheating();

        $this->expectException(InvalidOvenStateException::class);
        $this->oven->bake();
    }

    public function testOverheatingToColdForbidsBake(): void
    {
        $this->oven->ready();
        $this->oven->overheating();
        $this->oven->cold();

        $this->expectException(InvalidOvenStateException::class);
        $this->oven->bake();
    }

    public function testColdOverheatingThrowsException(): void
    {
        $this->expectException(InvalidOvenStateException::class);
        $this->oven->overheating();
    }
}

