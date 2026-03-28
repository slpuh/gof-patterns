<?php

namespace App\Patterns\Behavioral\TemplateMethod;

abstract class FileWriter
{
    private const FILE_PATH = __DIR__ . '/../../../../logs/data.log';

    final public function write(): string
    {
        $data = $this->getData();
        file_put_contents(self::FILE_PATH, $data . PHP_EOL, FILE_APPEND);
        return "Записано в data.log: " . $data;
    }

    abstract protected function getData(): string;
}
