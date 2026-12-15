<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

interface AbstractOrderedObjectSequenceInterface
{
    /**
     * Returns the next item to be removed, without removing it, or null if there are none.
     */
    public function peek(): mixed;

    /**
     * Returns list of items from stack.
     *
     * @return list<mixed>
     */
    public function getSequenceItems(): array;

    /**
     * Adds the items to the end in the given order. Array keys are ignored.
     *
     * @param array<mixed> $items
     *
     * @return $this
     */
    public function addItems(array $items): self;

    /**
     * Returns bool based on whether the stack is empty or not.
     */
    public function isEmpty(): bool;
}
