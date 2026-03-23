<?php

namespace App\Patterns\Behavioral\State;

class Oven
{
    private OvenStateInterface $state;

    public function __construct()
    {
        $this->state = OvenStateFactory::get(ColdOvenState::class);
    }

    public function setState(OvenStateInterface $state): void
    {
        $this->state = $state;
    }

    /** @throws InvalidOvenStateException */
    public function coolDown(): void
    {
        $this->state->coolDown($this);
    }

    /** @throws InvalidOvenStateException */
    public function heatUp(): void
    {
        $this->state->heatUp($this);
    }

    /** @throws InvalidOvenStateException */
    public function overheat(): void
    {
        $this->state->overheat($this);
    }

    /** @throws InvalidOvenStateException */
    public function bake(): string
    {
        return $this->state->bake($this);
    }
}

