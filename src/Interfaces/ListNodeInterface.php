<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

use Nanobash\DataStructures\ListNode;

interface ListNodeInterface
{
    public function getOrderIndex(): int;

    public function getData(): mixed;

    public function setData(mixed $data): ListNode;

    public function getNext(): ?ListNode;

    public function getPrevious(): ?ListNode;
}
