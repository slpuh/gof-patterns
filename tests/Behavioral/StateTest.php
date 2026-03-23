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
        $this->oven->heatUp();
        self::assertEquals('Піца готується.', $this->oven->bake());
    }

    public function testReadyToOverheatedForbidsBake(): void
    {
        $this->oven->heatUp();
        $this->oven->overheat();

        $this->expectException(InvalidOvenStateException::class);
        $this->oven->bake();
    }

    public function testOverheatedToColdForbidsBake(): void
    {
        $this->oven->heatUp();
        $this->oven->overheat();
        $this->oven->coolDown();

        $this->expectException(InvalidOvenStateException::class);
        $this->oven->bake();
    }

    public function testColdOverheatThrowsException(): void
    {
        $this->expectException(InvalidOvenStateException::class);
        $this->oven->overheat();
    }
}

