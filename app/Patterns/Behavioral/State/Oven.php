<?php

namespace App\Patterns\Behavioral\State;

class Oven
{
    private OvenStateInterface $state;

    public function __construct()
    {
        $this->state = new ColdOvenState();
    }

    public function setState(OvenStateInterface $state): void
    {
        $this->state = $state;
    }

    /** @throws InvalidOvenStateException */
    public function cold(): void
    {
        $this->state->cold($this);
    }

    /** @throws InvalidOvenStateException */
    public function ready(): void
    {
        $this->state->ready($this);
    }

    /** @throws InvalidOvenStateException */
    public function overheating(): void
    {
        $this->state->overheating($this);
    }

    /** @throws InvalidOvenStateException */
    public function bake(): string
    {
        return $this->state->bake();
    }
}

