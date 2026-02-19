<?php

namespace Tests\Structural;

use App\Patterns\Structural\Composite\Composite;
use App\Patterns\Structural\Composite\Leaf;
use PHPUnit\Framework\TestCase;

class CompositeTest extends TestCase
{
    public function testIncrementLeaf(): void
    {
        $leaf1 = new Leaf(4);
        $leaf2 = new Leaf(8);

        $root = new Composite();
        $root->add($leaf1);
        $root->add($leaf2);

        $root->increment();

        $this->assertSame(5, $leaf1->getValue());
        $this->assertSame(9, $leaf2->getValue());
    }

    public function testDecrementLeaf(): void
    {
        $leaf1 = new Leaf(4);
        $leaf2 = new Leaf(8);

        $root = new Composite();
        $root->add($leaf1);
        $root->add($leaf2);

        $root->decrement();

        $this->assertSame(3, $leaf1->getValue());
        $this->assertSame(7, $leaf2->getValue());
    }

    public function testIncrementComposite(): void
    {
        $leaf1 = new Leaf(2);
        $leaf2 = new Leaf(5);
        $leaf3 = new Leaf(10);

        $branch = new Composite();
        $branch->add($leaf2);
        $branch->add($leaf3);

        $root = new Composite();
        $root->add($leaf1);
        $root->add($branch);

        $root->increment();

        $this->assertSame(3, $leaf1->getValue());
        $this->assertSame(6, $leaf2->getValue());
        $this->assertSame(11, $leaf3->getValue());
    }

    public function testDecrementComposite(): void
    {
        $leaf1 = new Leaf(2);
        $leaf2 = new Leaf(5);
        $leaf3 = new Leaf(10);

        $branch = new Composite();
        $branch->add($leaf2);
        $branch->add($leaf3);

        $root = new Composite();
        $root->add($leaf1);
        $root->add($branch);

        $root->decrement();

        $this->assertSame(1, $leaf1->getValue());
        $this->assertSame(4, $leaf2->getValue());
        $this->assertSame(9, $leaf3->getValue());
    }

    public function testEmptyComposite(): void
    {
        $root = new Composite();

        $root->increment();
        $root->decrement();

        $this->assertTrue(true);
    }
}