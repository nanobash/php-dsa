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
 *
 * @package Nanobash\DataStructures
 */
class Queue extends AbstractOrderedObjectSequence implements QueueInterface
{
    /**
     * @inheritDoc
     */
    public function enqueue($item): QueueInterface
    {
        $this->items[] = $item;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function dequeue()
    {
        return array_shift($this->items);
    }

    /**
     * @inheritDoc
     */
    public function peek()
    {
        return array_first($this->items);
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
}
