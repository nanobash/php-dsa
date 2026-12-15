<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Countable;
use Nanobash\DataStructures\Interfaces\AbstractOrderedObjectSequenceInterface;

/**
 * Shared behavior of Stack and Queue. Each of them chooses how to store its items.
 */
abstract class AbstractOrderedObjectSequence implements AbstractOrderedObjectSequenceInterface, Countable
{
    /**
     * @param array<mixed> $items
     */
    public function __construct(array $items = [])
    {
        $this->addItems($items);
    }

    /**
     * @inheritDoc
     */
    public function addItems(array $items): AbstractOrderedObjectSequenceInterface
    {
        foreach ($items as $item) {
            $this->append($item);
        }

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function isEmpty(): bool
    {
        return 0 === $this->count();
    }

    /**
     * Adds a single item to the end.
     */
    abstract protected function append(mixed $item): void;
}
