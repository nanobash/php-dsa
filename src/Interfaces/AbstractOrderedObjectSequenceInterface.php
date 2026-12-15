<?php

declare(strict_types=1);

namespace ProjectX\DataStructure\Interfaces;

interface AbstractOrderedObjectSequenceInterface
{
    /**
     * Returns the next item to be removed, without removing it, or null if there are none.
     *
     * @return mixed
     */
    public function peek();

    /**
     * Returns list of items from stack.
     *
     * @return array
     */
    public function getSequenceItems(): array;

    /**
     * Sets items to the stack items list.
     *
     * @param array $items
     *
     * @return $this
     */
    public function setSequenceItems(array $items): self;

    /**
     * Reverse the items of the stack.
     *
     * @return $this
     */
    public function reverseSequence(): self;

    /**
     * Returns bool based on whether the stack is empty or not.
     *
     * @return bool
     */
    public function isEmpty(): bool;
}
