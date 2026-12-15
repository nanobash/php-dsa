<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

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
     * Adds the items to the end in the given order. Array keys are ignored.
     *
     * @param array $items
     *
     * @return $this
     */
    public function setSequenceItems(array $items): self;

    /**
     * Returns bool based on whether the stack is empty or not.
     *
     * @return bool
     */
    public function isEmpty(): bool;
}
