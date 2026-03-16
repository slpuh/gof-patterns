<?php

namespace App\Patterns\Behavioral\Iterator;

readonly class Book
{
    public function __construct(
        public string $author,
        public string $title,
        public int    $year
    ) {}
}