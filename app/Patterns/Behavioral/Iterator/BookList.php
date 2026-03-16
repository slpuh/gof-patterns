<?php

namespace App\Patterns\Behavioral\Iterator;

class BookList implements BookCollectionInterface
{
    private array $books = [];

    public function addBooks(array $books): static
    {
        foreach ($books as $book) {
            $this->books[] = $book;
        }
        return $this;
    }

    public function getIteratorByAuthor(): BookListIterator
    {
        return new AuthorIterator($this->books);
    }

    public function getIteratorByTitle(): BookListIterator
    {
        return new TitleIterator($this->books);
    }

    public function getIteratorByYear(): BookListIterator
    {
        return new YearIterator($this->books);
    }
}


