<?php

namespace App\Patterns\Behavioral\Iterator;

class AuthorIterator extends BookListIterator
{
    protected function getComparison(): callable
    {
        return fn(Book $a, Book $b) => $a->author <=> $b->author;
    }
}
