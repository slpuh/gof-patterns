<?php

namespace App\Patterns\Behavioral\Iterator;


class YearIterator extends BookListIterator
{
    protected function getComparison(): callable
    {
        return fn(Book $a, Book $b) => $a->year <=> $b->year;
    }
}
