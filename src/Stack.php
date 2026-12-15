<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Generator;
use Nanobash\DataStructures\Interfaces\StackInterface;

/**
 * Data Structure: Stack
 *
 * Pros:
 *      Stacks are great for programs where reversing things are needed.
 *      Stacks are great for keeping track of state as things are pushed on and popped off the stacks.
 *      Add/Remove a lot from the end of the data structure, stacks are great option, as pushing, peeking & popping takes
 *          very little time, often O(1) constant time.
 *      Stacks are advantageous for last in, first out (LIFO) policy.
 *
 * @package Nanobash\DataStructures
 */
class Stack extends AbstractOrderedObjectSequence implements StackInterface
{
    /** @var list<mixed> */
    private array $items = [];

    /**
     * @inheritDoc
     */
    public function push(mixed $item): StackInterface
    {
        $this->append($item);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function pop(): mixed
    {
        return array_pop($this->items);
    }

    /**
     * @inheritDoc
     */
    public function peek(): mixed
    {
        return array_last($this->items);
    }

    /**
     * @inheritDoc
     */
    public function lifoGenerator(): Generator
    {
        foreach (array_reverse($this->items) as $item) {
            yield $item;
        }
    }

    /**
     * @inheritDoc
     */
    public function getSequenceItems(): array
    {
        return $this->items;
    }

    /**
     * @inheritDoc
     */
    public function count(): int
    {
        return count($this->items);
    }

    protected function append(mixed $item): void
    {
        $this->items[] = $item;
    }
}
