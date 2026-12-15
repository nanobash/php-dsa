<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

use Generator;

interface QueueInterface
{
    /**
     * Enqueues item to the Queue.
     *
     * @return $this
     */
    public function enqueue(mixed $item): QueueInterface;

    /**
     * Dequeues item from the front of the Queue, or returns null if it is empty.
     */
    public function dequeue(): mixed;

    /**
     * Yields generator instance.
     */
    public function fifoGenerator(): Generator;
}
