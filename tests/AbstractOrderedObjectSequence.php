<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Nanobash\DataStructures\Queue;
use Nanobash\DataStructures\Stack;

class AbstractOrderedObjectSequence extends TestCase
{
    /** @var Stack|Queue */
    protected $seriesOfOrderedObjects;

    public function testPeekReturnsNull(): void
    {
        $this->assertNull($this->seriesOfOrderedObjects->peek(), "The ordered object sequence does not return null!");
    }

    /**
     * @param mixed ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testGetAndSetItems(...$args): void
    {
        $this->seriesOfOrderedObjects->addItems($args);

        $this->assertSame($args, $this->seriesOfOrderedObjects->getSequenceItems(), "The ordered object sequence does not container correct items!");
        $this->assertNotTrue($this->seriesOfOrderedObjects->isEmpty(), "The ordered objects sequence is not empty!");
    }

    public function testAddingItemsIgnoresTheirKeys(): void
    {
        $this->seriesOfOrderedObjects->addItems(["a" => "foo", "b" => "bar"]);
        $this->seriesOfOrderedObjects->addItems(["a" => "new"]);

        $this->assertSame(["foo", "bar", "new"], $this->seriesOfOrderedObjects->getSequenceItems());
    }

    public function testConstructorIgnoresKeys(): void
    {
        $sequence = new ($this->seriesOfOrderedObjects::class)(["a" => "foo", 7 => "bar"]);

        $this->assertSame(["foo", "bar"], $sequence->getSequenceItems());
    }

    public function testCloneIsIndependent(): void
    {
        $this->seriesOfOrderedObjects->addItems(["foo", "bar"]);

        $clone = clone $this->seriesOfOrderedObjects;
        $clone->addItems(["new"]);

        $this->assertSame(["foo", "bar"], $this->seriesOfOrderedObjects->getSequenceItems());
        $this->assertSame(["foo", "bar", "new"], $clone->getSequenceItems());
    }

    public function testEmpty(): void
    {
        $this->assertTrue($this->seriesOfOrderedObjects->isEmpty(), "The ordered object sequence is not empty!");
    }

    /**
     * @param mixed ...$args
     */
    #[DataProvider('itemsProvider')]
    public function testCount(...$args): void
    {
        $length = count($args);

        $this->seriesOfOrderedObjects->addItems([1, true, '', (new \stdClass()), 1.4, function() {}, "/stuff/"]);
        $this->seriesOfOrderedObjects->addItems($args);

        $this->assertSame($args[$length - 1] + 7, $this->seriesOfOrderedObjects->count());
    }

    /**
     * @return array
     */
    public static function itemsProvider(): array
    {
        return [
            [0, null, '', "foo", false, function () {return "closure";}, 7],
            [2, 4, 6, 4],
            ["foo", "bar", "foobar", 4],
            ["foo", 20, '', 10.404, null, true, ["foo", "bar"], function () {return new \stdClass();}, 9],
        ];
    }
}
