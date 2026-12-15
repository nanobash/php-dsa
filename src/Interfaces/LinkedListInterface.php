<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

use Countable;
use Nanobash\DataStructures\Exceptions\LinkedListNodeNotFound;
use Nanobash\DataStructures\ListNode;
use Nanobash\DataStructures\Order;

/**
 * Doubly LinkedList interface.
 */
interface LinkedListInterface extends Countable
{
    /**
     * Returns the head of the LinkedList.
     */
    public function getHead(): ?ListNode;

    /**
     * Returns the tail of the LinkedList.
     */
    public function getTail(): ?ListNode;

    /**
     * Adds an element next to the one at the specified index.
     *
     * The order only decides from which end the index is counted: "before" is always the side closer to the head.
     *
     * @throws LinkedListNodeNotFound
     */
    public function add(mixed $data, int $index = 0, Order $order = Order::Asc, bool $before = true): LinkedListInterface;

    /**
     * Deletes the element at the specified index.
     *
     * @throws LinkedListNodeNotFound
     */
    public function delete(int $index, Order $order = Order::Asc): LinkedListInterface;

    /**
     * Adds an element in front of the LinkedList.
     */
    public function addFirst(mixed $data): LinkedListInterface;

    /**
     * Deletes the element from the front of the LinkedList.
     *
     * @throws LinkedListNodeNotFound
     */
    public function deleteFirst(): LinkedListInterface;

    /**
     * Adds an element in the back of the LinkedList.
     */
    public function addLast(mixed $data): LinkedListInterface;

    /**
     * Deletes the element from the back of the LinkedList.
     *
     * @throws LinkedListNodeNotFound
     */
    public function deleteLast(): LinkedListInterface;

    /**
     * Returns the node at the specified index.
     *
     * @throws LinkedListNodeNotFound
     */
    public function find(int $index = 0, Order $order = Order::Asc): ListNode;

    /**
     * Returns the data of all the elements, keyed by the order in which they were added.
     *
     * @return array<int, mixed>
     */
    public function getAll(Order $order = Order::Asc): array;
}
