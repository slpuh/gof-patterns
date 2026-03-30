<?php

namespace App\Patterns\Behavioral\Memento;

class DocumentEditor implements OriginatorInterface
{
    private string $document = '';
    private int $version = 0;

    public function setContent(string $content): void
    {
        $this->document = $content;
    }

    public function getContent(): string
    {
        return $this->document;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function save(): MementoInterface
    {
        $this->version++;
        return new EditorMemento($this->document, $this->version);
    }

    public function restore(MementoInterface $memento): void
    {
        $this->document = $memento->getDocument();
        $this->version = $memento->getVersion();
    }
}
