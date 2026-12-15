<?php

declare(strict_types=1);

namespace ProjectX\DataStructure\Test;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use ProjectX\DataStructure\Queue;

class QueueTest extends AbstractOrderedObjectSequence
{
    public function setUp(): void
    {
        $this->seriesOfOrderedObjects = new Queue();
    }

    public function tearDown(): void
    {
        $this->seriesOfOrderedObjects = null;
    }

    /**
     * @param mixed ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testStackConstructor(...$args)
    {
        if (null !== $this->seriesOfOrderedObjects) {
            $this->seriesOfOrderedObjects = null;
        }

        $this->seriesOfOrderedObjects = new Queue($args);

        $this->assertNotEmpty($this->seriesOfOrderedObjects->getSequenceItems(), "The seriesOfOrderedObjects is empty!");
        $this->assertSame($args[0], $this->seriesOfOrderedObjects->peek(), "The peek method does not return a correct item!");
        $this->assertSame(count($args), $this->seriesOfOrderedObjects->count(), "The items quantity does not match");

        $this->seriesOfOrderedObjects->dequeue();
        array_shift($args);

        $this->assertSame($args, $this->seriesOfOrderedObjects->getSequenceItems(), "The items do not match!");
    }

    /**
     * @param mixed $foo
     * @param mixed $bar
     * @param mixed $fooBar
     * @param mixed ...$rest
     */
    #[DataProvider('itemsProvider')]
    public function testEnqueueNotEmpty($foo, $bar, $fooBar, ...$rest): void
    {
        $this->assertNotEmpty($this->seriesOfOrderedObjects->setSequenceItems([$foo, $bar, $fooBar]), "The stack is empty!");
    }

    /**
     * @param array ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testEnqueue(...$args): void
    {
        foreach ($args as $arg) {
            $this->seriesOfOrderedObjects->enqueue($arg);
        }

        $this->assertSame($args, $this->seriesOfOrderedObjects->getSequenceItems(), "The stack does not contain all data!");
        $this->assertSame(count($args), $this->seriesOfOrderedObjects->count(), "Elements quantity of the stack should be: " . count($args));
    }

    public function testPeekReturnsTheNextItemToDequeue(): void
    {
        $this->seriesOfOrderedObjects->enqueue("foo")->enqueue("bar");

        $this->assertSame("foo", $this->seriesOfOrderedObjects->peek());
        $this->assertSame("foo", $this->seriesOfOrderedObjects->dequeue());
        $this->assertSame("bar", $this->seriesOfOrderedObjects->peek());
    }

    public function testPeekAfterUnsettingTheFirstItem(): void
    {
        $this->seriesOfOrderedObjects->enqueue("foo")->enqueue("bar");

        unset($this->seriesOfOrderedObjects[0]);

        $this->assertSame("bar", $this->seriesOfOrderedObjects->peek());
    }

    public function testDequeueOnEmptyQueueKeepsItUsable(): void
    {
        $this->seriesOfOrderedObjects->dequeue();

        $this->assertCount(0, $this->seriesOfOrderedObjects);

        $this->seriesOfOrderedObjects->enqueue("foo");

        $this->assertCount(1, $this->seriesOfOrderedObjects);
        $this->assertSame("foo", $this->seriesOfOrderedObjects->peek());
    }

    public function testDequeueReturnsNull(): void
    {
        $this->assertNull($this->seriesOfOrderedObjects->dequeue(), "The stack does not return null!");
    }

    /**
     * @param mixed ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testDequeue(...$args): void
    {
        $this->seriesOfOrderedObjects->setSequenceItems($args);

        $actual = array_shift($args);
        $expected = $this->seriesOfOrderedObjects->dequeue();

        $this->assertSame($expected, $actual, "The dequeue element does not match!");
        $this->assertSame($args, $this->seriesOfOrderedObjects->getSequenceItems(), "The stack does not correct items!");
        $this->assertSame(count($args), $this->seriesOfOrderedObjects->count(), "Elements quantity of the stack should be: " . count($args));
    }

    /**
     * @param mixed ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testLifoGenerator(...$args): void
    {
        $this->seriesOfOrderedObjects->setSequenceItems($args);

        $generator = $this->seriesOfOrderedObjects->fifoGenerator();

        $this->assertInstanceOf(Generator::class, $generator, "The method does not return Generator instance!");

        $length = 0;

        foreach ($generator as $item) {
            $this->assertSame($args[$length], $item, "The Generator does not return items in correct order!");

            ++$length;
        }
    }
}
