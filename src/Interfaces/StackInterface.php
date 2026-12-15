<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Interfaces;

use Generator;

interface StackInterface
{
    /**
     * Pushes item to the stack.
     *
     * @return $this
     */
    public function push(mixed $item): self;

    /**
     * Pops off item from the end of the stack, or returns null if it is empty.
     */
    public function pop(): mixed;

    /**
     * Yields generator instance.
     */
    public function lifoGenerator(): Generator;
}
