<?php

namespace App\Patterns\Structural\Composite;

interface Component
{
    public function increment(): void;
    public function decrement(): void;
}