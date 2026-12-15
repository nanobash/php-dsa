<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

use Nanobash\DataStructures\Interfaces\ListNodeInterface;

class ListNode implements ListNodeInterface
{
    private mixed $data;

    private ?ListNode $next = null;

    private ?ListNode $previous = null;

    private int $orderIndex = 1;

    public function __construct(mixed $data)
    {
        $this->setData($data);
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    public function setData(mixed $data): ListNode
    {
        $this->data = $data;

        return $this;
    }

    public function getNext(): ?ListNode
    {
        return $this->next;
    }

    public function getPrevious(): ?ListNode
    {
        return $this->previous;
    }

    public function getOrderIndex(): int
    {
        return $this->orderIndex;
    }

    protected function setNext(?ListNode $listNode): ListNode
    {
        $this->next = $listNode;

        return $this;
    }

    protected function setPrevious(?ListNode $listNode): ListNode
    {
        $this->previous = $listNode;

        return $this;
    }

    protected function setOrderIndex(int $orderIndex): ListNode
    {
        $this->orderIndex = $orderIndex;

        return $this;
    }

    /**
     * Increases order index of the linkedList element.
     */
    protected function increaseOrderIndex(): ListNode
    {
        ++$this->orderIndex;

        return $this;
    }
}
