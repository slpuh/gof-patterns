<?php

namespace App\Patterns\Behavioral\Memento;

class EditorMemento implements MementoInterface
{
    private string $document;
    private int $version;

    public function __construct(string $document, int $version)
    {
        $this->document = $document;
        $this->version = $version;
    }

    public function getDocument(): string
    {
        return $this->document;
    }

    public function getVersion(): int
    {
        return $this->version;
    }
}
