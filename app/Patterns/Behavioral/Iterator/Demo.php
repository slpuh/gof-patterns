<?php

namespace App\Patterns\Behavioral\Iterator;


use Random\RandomException;

class Demo
{
    private const COL_AUTHOR = 30;
    private const COL_TITLE = 30;
    private const PADDING = 2;
    private const LINE_WIDTH = self::PADDING + self::COL_AUTHOR + self::PADDING + self::COL_TITLE + self::PADDING + 2 * self::PADDING + self::PADDING;

    /**
     * @throws RandomException
     */
    public static function run(BookCollectionInterface $collection = null): array
    {
        $output = [];

        $output[] = "=== Iterator Pattern Demo ===\n";
        $collection ??= (new BookList())->addBooks(BookListFactory::create());

        self::printSortList($collection->getIteratorByAuthor(), $output, 'автором');
        self::printSortList($collection->getIteratorByTitle(), $output, 'назвою');
        self::printSortList($collection->getIteratorByYear(), $output, 'роком видання');

        return $output;
    }

    private static function mbPadRight(string $str, int $length): string
    {
        $pad = $length - mb_strlen($str);
        return $str . str_repeat(' ', max(0, $pad));
    }

    private static function printSortList(BookListIterator $iterator, array &$output, string $sortBy): void
    {
        $output[] = "Сортування за: {$sortBy}";
        $output[] = str_repeat('─', self::LINE_WIDTH);

        foreach ($iterator as $book) {
            $author = mb_substr($book->author, 0, self::COL_AUTHOR);
            $title = mb_substr($book->title, 0, self::COL_TITLE);
            $output[] = sprintf("│ %s│ %s│ %4d │",
                self::mbPadRight($author, self::COL_AUTHOR),
                self::mbPadRight($title, self::COL_TITLE),
                $book->year
            );
            $output[] = str_repeat('─', self::LINE_WIDTH);
        }
    }
}

