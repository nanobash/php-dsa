<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Countable;
use Nanobash\DataStructures\Interfaces\AbstractOrderedObjectSequenceInterface;

abstract class AbstractOrderedObjectSequence implements AbstractOrderedObjectSequenceInterface, Countable
{
    protected $items = [];

    public function __construct(array $items = [])
    {
        $this->items = array_values($items);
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
        $this->items = array_merge($this->items, array_values($items));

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
    public function count(): int
    {
        return count($this->items);
    }
}
