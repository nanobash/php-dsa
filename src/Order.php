<?php

declare(strict_types=1);

namespace Nanobash\DataStructures;

/**
 * The direction in which a LinkedList is read: from the head or from the tail.
 */
enum Order
{
    case Asc;
    case Desc;
}
