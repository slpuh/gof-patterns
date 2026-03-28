<?php

namespace App\Patterns\Behavioral\TemplateMethod;

class TimeFileWriter extends FileWriter
{
    protected function getData(): string
    {
        return date('H:i:s');
    }
}
