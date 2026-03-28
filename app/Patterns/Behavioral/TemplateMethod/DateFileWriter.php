<?php

namespace App\Patterns\Behavioral\TemplateMethod;

class DateFileWriter extends FileWriter
{
    protected function getData(): string
    {
        return date('Y-m-d');
    }
}
