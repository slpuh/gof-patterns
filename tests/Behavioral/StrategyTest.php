<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Strategy\BubbleSort;
use App\Patterns\Behavioral\Strategy\ListSorter;
use App\Patterns\Behavioral\Strategy\QuickSort;
use PHPUnit\Framework\TestCase;

class StrategyTest extends TestCase
{
    public function testBubbleSortSortsArray(): void
    {
        $sorter = new ListSorter(new BubbleSort());
        $this->assertSame([1, 2, 3, 4, 5], $sorter->sort([3, 1, 4, 5, 2]));
    }

    public function testQuickSortSortsArray(): void
    {
        $sorter = new ListSorter(new QuickSort());
        $this->assertSame([1, 2, 3, 4, 5], $sorter->sort([3, 1, 4, 5, 2]));
    }

    public function testSetStrategyChangesAlgorithm(): void
    {
        $sorter = new ListSorter(new BubbleSort());
        $sorter->setStrategy(new QuickSort());
        $this->assertSame([1, 2, 3], $sorter->sort([3, 1, 2]));
    }

    public function testSortEmptyArray(): void
    {
        $sorter = new ListSorter(new QuickSort());
        $this->assertSame([], $sorter->sort([]));
    }

    public function testSortSingleElement(): void
    {
        $sorter = new ListSorter(new BubbleSort());
        $this->assertSame([42], $sorter->sort([42]));
    }

    public function testSortAlreadySorted(): void
    {
        $sorter = new ListSorter(new QuickSort());
        $this->assertSame([1, 2, 3, 4, 5], $sorter->sort([1, 2, 3, 4, 5]));
    }
}