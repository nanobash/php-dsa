<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Nanobash\DataStructures\Exceptions\LinkedListNodeNotFound;
use Nanobash\DataStructures\Interfaces\LinkedListInterface;
use Stringable;

class LinkedList implements LinkedListInterface, Stringable
{
    private ?ListNode $head = null;

    private ?ListNode $tail = null;

    private int $count = 0;

    private int $nextOrderIndex = 1;

    /**
     * @param array<mixed> $items Items to add in the given order. Array keys are ignored.
     */
    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            $this->addLast($item);
        }
    }

    /**
     * Copies the nodes, so that changing the clone does not affect the original.
     */
    public function __clone(): void
    {
        $node = $this->head;
        $previous = null;
        $this->head = null;

        while (null !== $node) {
            $copy = new ListNode($node->getData());
            $copy->setOrderIndex($node->getOrderIndex());
            $copy->setPrevious($previous);

            if (null !== $previous) {
                $previous->setNext($copy);
            } else {
                $this->head = $copy;
            }

            $previous = $copy;
            $node = $node->getNext();
        }

        $this->tail = $previous;
    }

    public function __toString(): string
    {
        $fmt = '';

        $fmt .= "Head -> " . $this->describe($this->head);
        $fmt .= "\n";
        $fmt .= "Tail -> " . $this->describe($this->tail);

        return $fmt;
    }

    /**
     * @inheritDoc
     */
    public function getHead(): ?ListNode
    {
        return $this->head;
    }

    /**
     * @inheritDoc
     */
    public function getTail(): ?ListNode
    {
        return $this->tail;
    }

    /**
     * @inheritDoc
     *
     * @throws LinkedListNodeNotFound
     */
    public function find(int $index = 0, Order $order = Order::Asc): ListNode
    {
        if ($index < 0 || $index >= $this->count) {
            throw new LinkedListNodeNotFound("LinkedList node not found!");
        }

        $pointer = $order === Order::Asc ? $this->head : $this->tail;

        for (; $index > 0; --$index) {
            $pointer = $order === Order::Asc ? $pointer->getNext() : $pointer->getPrevious();
        }

        return $pointer;
    }

    /**
     * @inheritDoc
     *
     * @throws LinkedListNodeNotFound
     */
    public function add(mixed $data, int $index = 0, Order $order = Order::Asc, bool $before = true): LinkedListInterface
    {
        $current = $this->find($index, $order);

        $newListNode = new ListNode($data);

        if (true === $before) {
            $currentPrevious = $current->getPrevious();

            $newListNode->setNext($current);
            $newListNode->setPrevious($currentPrevious);
            $current->setPrevious($newListNode);

            if (null !== $currentPrevious) {
                $currentPrevious->setNext($newListNode);
            } else {
                $this->head = $newListNode;
            }
        } else {
            $currentNext = $current->getNext();

            $newListNode->setNext($currentNext);
            $newListNode->setPrevious($current);
            $current->setNext($newListNode);

            if (null !== $currentNext) {
                $currentNext->setPrevious($newListNode);
            } else {
                $this->tail = $newListNode;
            }
        }

        $newListNode->setOrderIndex($this->nextOrderIndex);

        ++$this->nextOrderIndex;
        ++$this->count;

        return $this;
    }

    /**
     * @inheritDoc
     *
     * @throws LinkedListNodeNotFound
     */
    public function delete(int $index, Order $order = Order::Asc): LinkedListInterface
    {
        $current = $this->find($index, $order);

        $previous = $current->getPrevious();
        $next = $current->getNext();

        if (null !== $previous) {
            $previous->setNext($next);
        } else {
            $this->head = $next;
        }

        if (null !== $next) {
            $next->setPrevious($previous);
        } else {
            $this->tail = $previous;
        }

        --$this->count;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function addFirst(mixed $data): LinkedListInterface
    {
        $newListNode = new ListNode($data);

        $newListNode->setNext($this->head);
        $newListNode->setOrderIndex($this->nextOrderIndex);

        if (null !== $this->head) {
            $this->head->setPrevious($newListNode);
        }

        if (0 === $this->count()) {
            $this->tail = $newListNode;
        }

        $this->head = $newListNode;

        ++$this->nextOrderIndex;
        ++$this->count;

        return $this;
    }

    /**
     * @inheritDoc
     *
     * @throws LinkedListNodeNotFound
     */
    public function deleteFirst(): LinkedListInterface
    {
        if (0 === $this->count) {
            throw new LinkedListNodeNotFound("LinkedList node not found!");
        }

        $this->head = $this->head->getNext();

        if (null !== $this->head) {
            $this->head->setPrevious(null);
        }

        --$this->count;

        if (0 === $this->count) {
            $this->tail = null;
        }

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function addLast(mixed $data): LinkedListInterface
    {
        $newListNode = new ListNode($data);

        $newListNode->setPrevious($this->tail);
        $newListNode->setOrderIndex($this->nextOrderIndex);

        if (null !== $this->tail) {
            $this->tail->setNext($newListNode);
        }

        if (0 === $this->count()) {
            $this->head = $newListNode;
        }

        $this->tail = $newListNode;

        ++$this->nextOrderIndex;
        ++$this->count;

        return $this;
    }

    /**
     * @inheritDoc
     *
     * @throws LinkedListNodeNotFound
     */
    public function deleteLast(): LinkedListInterface
    {
        if (0 === $this->count) {
            throw new LinkedListNodeNotFound("LinkedList node not found!");
        }

        $this->tail = $this->tail->getPrevious();

        if (null !== $this->tail) {
            $this->tail->setNext(null);
        }

        --$this->count;

        if (0 === $this->count) {
            $this->head = null;
        }

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getAll(Order $order = Order::Asc): array
    {
        if (null === $this->head) {
            return [];
        }

        $list = [];

        $pointer = $order === Order::Asc ? $this->head : $this->tail;

        do {
            $list[$pointer->getOrderIndex()] = $pointer->getData();
        } while (null !== ($pointer = $order === Order::Asc ? $pointer->getNext() : $pointer->getPrevious()));

        return $list;
    }

    public function count(): int
    {
        return $this->count;
    }

    /**
     * Returns the data of the node as text, or its type if it can't be converted.
     */
    private function describe(?ListNode $node): string
    {
        if (null === $node) {
            return "NULL";
        }

        $data = $node->getData();

        if (null === $data || is_scalar($data) || $data instanceof Stringable) {
            return (string) $data;
        }

        return get_debug_type($data);
    }
}
