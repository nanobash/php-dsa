<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Generator;
use Nanobash\DataStructures\Interfaces\QueueInterface;

/**
 * Data Structure: Queue
 *
 * Pros:
 *      Queues are advantageous for first in, first out (FIFO) policy.
 *      Items are stored in a LinkedList, so adding and removing both take O(1) constant time.
 *
 * @package Nanobash\DataStructures
 */
class Queue extends AbstractOrderedObjectSequence implements QueueInterface
{
    private LinkedList $items;

    /**
     * @param array<mixed> $items
     */
    public function __construct(array $items = [])
    {
        $this->items = new LinkedList();

        parent::__construct($items);
    }

    public function __clone(): void
    {
        $this->items = clone $this->items;
    }

    /**
     * Stores only the items, because serializing linked nodes fails for long queues.
     *
     * @return list<mixed>
     */
    public function __serialize(): array
    {
        return $this->getSequenceItems();
    }

    /**
     * @param list<mixed> $data
     */
    public function __unserialize(array $data): void
    {
        $this->items = new LinkedList($data);
    }

    /**
     * @inheritDoc
     */
    public function enqueue(mixed $item): QueueInterface
    {
        $this->append($item);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function dequeue(): mixed
    {
        $first = $this->items->getHead();

        if (null === $first) {
            return null;
        }

        $this->items->deleteFirst();

        return $first->getData();
    }

    /**
     * @inheritDoc
     */
    public function peek(): mixed
    {
        return $this->items->getHead()?->getData();
    }

    /**
     * @inheritDoc
     */
    public function fifoGenerator(): Generator
    {
        foreach ($this->getSequenceItems() as $item) {
            yield $item;
        }
    }

    /**
     * @inheritDoc
     */
    public function getSequenceItems(): array
    {
        return array_values($this->items->getAll());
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
        $this->items->addLast($item);
    }
}
