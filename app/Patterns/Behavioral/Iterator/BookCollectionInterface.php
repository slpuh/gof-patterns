<?php

namespace App\Patterns\Behavioral\Iterator;

interface BookCollectionInterface
{
    public function addBooks(array $books): static;

    public function getIteratorByAuthor(): BookListIterator;

    public function getIteratorByTitle(): BookListIterator;

    public function getIteratorByYear(): BookListIterator;
}