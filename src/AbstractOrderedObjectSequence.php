<?php

declare(strict_types=1);

namespace ProjectX\DataStructure;

use ArrayAccess;
use Countable;
use ProjectX\DataStructure\Interfaces\AbstractOrderedObjectSequenceInterface;

abstract class AbstractOrderedObjectSequence implements AbstractOrderedObjectSequenceInterface, ArrayAccess, Countable
{
    protected $items = [];

    public function __construct(array $items = [])
    {
        $this->items = $items;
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
    public function setSequenceItems(array $items): AbstractOrderedObjectSequenceInterface
    {
        $this->items = array_merge($this->items, $items);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function reverseSequence(): AbstractOrderedObjectSequenceInterface
    {
        $this->items = array_reverse($this->items);

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function isEmpty(): bool
    {
        return [] === $this->items;
    }

    /**
     * @inheritDoc
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->items[$offset]);
    }

    /**
     * @inheritDoc
     */
    public function offsetGet(mixed $offset): mixed
    {
        return $this->items[$offset] ?? null;
    }

    /**
     * @inheritDoc
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (null === $offset) {
            $this->items[] = $value;
        } else {
            $this->items[$offset] = $value;
        }
    }

    /**
     * @inheritDoc
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->items[$offset]);
    }

    /**
     * @inheritDoc
     */
    public function count(): int
    {
        return count($this->items);
    }
}
