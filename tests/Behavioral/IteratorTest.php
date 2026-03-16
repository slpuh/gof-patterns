<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Iterator\AuthorIterator;
use App\Patterns\Behavioral\Iterator\Book;
use App\Patterns\Behavioral\Iterator\BookList;
use App\Patterns\Behavioral\Iterator\Demo;
use App\Patterns\Behavioral\Iterator\TitleIterator;
use App\Patterns\Behavioral\Iterator\YearIterator;
use PHPUnit\Framework\TestCase;

class IteratorTest extends TestCase
{
    private array $books;

    protected function setUp(): void
    {
        $this->books = [
            new Book('Adams Douglas', 'The Hitchhiker Guide', 1979),
            new Book('Orwell George', 'Animal Farm', 1945),
            new Book('Tolkien John', 'Fellowship of the Ring', 1954),
            new Book('Asimov Isaac', 'Foundation', 1951),
        ];
    }

    public function testAuthorIteratorSortsAscending(): void
    {
        $list = (new BookList())->addBooks($this->books);
        $result = iterator_to_array($list->getIteratorByAuthor());

        $authors = array_map(fn(Book $b) => $b->author, $result);
        $sorted = $authors;
        sort($sorted);

        $this->assertSame($sorted, $authors);
    }

    public function testTitleIteratorSortsAscending(): void
    {
        $list = (new BookList())->addBooks($this->books);
        $result = iterator_to_array($list->getIteratorByTitle());

        $titles = array_map(fn(Book $b) => $b->title, $result);
        $sorted = $titles;
        sort($sorted);

        $this->assertSame($sorted, $titles);
    }

    public function testYearIteratorSortsAscending(): void
    {
        $list = (new BookList())->addBooks($this->books);
        $result = iterator_to_array($list->getIteratorByYear());

        $years = array_map(fn(Book $b) => $b->year, $result);
        $sorted = $years;
        sort($sorted);

        $this->assertSame($sorted, $years);
    }

    public function testIteratorIsRewindable(): void
    {
        $list = (new BookList())->addBooks($this->books);
        $iterator = $list->getIteratorByYear();

        $first = iterator_to_array($iterator);
        $iterator->rewind();
        $second = iterator_to_array($iterator);

        $this->assertSame(
            array_map(fn(Book $b) => $b->year, $first),
            array_map(fn(Book $b) => $b->year, $second)
        );
    }

    public function testEmptyBookListProducesInvalidIterator(): void
    {
        $list = new BookList();
        $iterator = $list->getIteratorByAuthor();

        $this->assertFalse($iterator->valid());
    }

    public function testIteratorTypesAreCorrect(): void
    {
        $list = (new BookList())->addBooks($this->books);

        $this->assertInstanceOf(AuthorIterator::class, $list->getIteratorByAuthor());
        $this->assertInstanceOf(TitleIterator::class, $list->getIteratorByTitle());
        $this->assertInstanceOf(YearIterator::class, $list->getIteratorByYear());
    }

    public function testDemoAcceptsExternalCollection(): void
    {
        $collection = (new BookList())->addBooks($this->books);
        $output     = Demo::run($collection);

        $this->assertNotEmpty($output);
        $this->assertStringContainsString('Adams', implode('', $output));
    }
}
