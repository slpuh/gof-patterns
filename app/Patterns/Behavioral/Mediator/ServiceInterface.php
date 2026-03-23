<?php

namespace App\Patterns\Behavioral\Mediator;

interface ServiceInterface
{
    public function execute(array $details): string;
}