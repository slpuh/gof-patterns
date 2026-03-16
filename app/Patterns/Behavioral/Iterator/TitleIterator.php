<?php

namespace App\Patterns\Behavioral\Iterator;


class TitleIterator extends BookListIterator
{
    protected function getComparison(): callable
    {
        return fn(Book $a, Book $b) => $a->title <=> $b->title;
    }
}
