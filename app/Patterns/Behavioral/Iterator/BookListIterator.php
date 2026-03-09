<?php

namespace App\Patterns\Behavioral\Iterator;

use Iterator;

abstract class BookListIterator implements Iterator
{
    protected array $sorted = [];
    private int     $position = 0;
    private bool    $isSorted  = false;

    public function __construct(array $books)
    {
        $this->sorted = $books;
    }

    abstract protected function getComparison(): callable;

    private function sort(): void
    {
        if (!$this->isSorted) {
            usort($this->sorted, $this->getComparison());
            $this->isSorted = true;
        }
    }

    public function current(): Book
    {
        $this->sort();
        return $this->sorted[$this->position];
    }
    public function key(): int
    {
        return $this->position;
    }
    public function next(): void
    {
        $this->position++;
    }
    public function rewind(): void
    {
        $this->sort();
        $this->position = 0;
    }
    public function valid(): bool
    {
        return isset($this->sorted[$this->position]);
    }
}


