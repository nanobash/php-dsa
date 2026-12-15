<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Nanobash\DataStructures\Exceptions\LinkedListNodeNotFound;
use Nanobash\DataStructures\LinkedList;
use Nanobash\DataStructures\Order;

class LinkedListTest extends TestCase
{
    private $linkedList;

    public function setUp(): void
    {
        $this->linkedList = new LinkedList();
    }

    public function tearDown(): void
    {
        $this->linkedList = null;
    }

    public function testConstructorAddsItemsInOrder(): void
    {
        $this->linkedList = new LinkedList(["x" => "a", "y" => "b", "z" => "c"]);

        $this->assertListContains(["a", "b", "c"]);
        $this->assertSame([1 => "a", 2 => "b", 3 => "c"], $this->linkedList->getAll());
    }

    public function testConstructorWithoutItems(): void
    {
        $this->linkedList = new LinkedList();

        $this->assertListContains([]);
    }

    /**
     * @throws LinkedListNodeNotFound
     */
    public function testFindOnNull()
    {
        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->find(101);
    }

    /**
     * @throws LinkedListNodeNotFound
     */
    public function testAddOnNull()
    {
        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->add("foo", 404);
    }

    public function testAddFirstAddLastAddFind()
    {
        $this->setUpLinkedList();

        $this->assertSame([
            6 => "heaps",
            7 => "doubly",
            4 => "stack",
            3 => "hashMap",
            10 => "queue",
            1 => "set",
            9 => "binary",
            8 => "singly",
            2 => "map",
            5 => "linkedList",
        ], $this->linkedList->getAll(Order::Asc));

        $this->assertSame([
            5 => "linkedList",
            2 => "map",
            8 => "singly",
            9 => "binary",
            1 => "set",
            10 => "queue",
            3 => "hashMap",
            4 => "stack",
            7 => "doubly",
            6 => "heaps",
        ], $this->linkedList->getAll(Order::Desc));

        $this->assertNotNull($this->linkedList->getHead());
        $this->assertNotNull($this->linkedList->getTail());
        $this->assertSame("heaps", $this->linkedList->getHead()->getData());
        $this->assertSame("linkedList", $this->linkedList->getTail()->getData());
        $this->assertSame(10, $this->linkedList->count());
        $this->assertSame(9, $this->linkedList
            ->getTail()
            ->getPrevious()
            ->getPrevious()
            ->getPrevious()
            ->getOrderIndex()
        );
        $this->assertSame(4, $this->linkedList
            ->getHead()
            ->getNext()
            ->getNext()
            ->getOrderIndex()
        );
        $this->assertSame("hashMap", $this->linkedList->find(3, Order::Asc)->getData());
        $this->assertSame("map", $this->linkedList->find(1, Order::Desc)->getData());
    }

    /**
     * @throws LinkedListNodeNotFound
     */
    public function testDeleteOnException()
    {
        $this->setUpLinkedList();

        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->delete(404);
    }

    /**
     * @throws LinkedListNodeNotFound
     */
    public function testDeleteFirst()
    {
        $this->setUpLinkedList();

        $this->assertSame(10, $this->linkedList->count());
        $this->assertSame("heaps", $this->linkedList->getHead()->getData());
        $this->assertSame("linkedList", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteFirst();

        $this->assertSame(9, $this->linkedList->count());
        $this->assertSame("doubly", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "map",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(8, $this->linkedList->count());
        $this->assertSame("stack", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "singly",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(7, $this->linkedList->count());
        $this->assertSame("hashMap", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "binary",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(6, $this->linkedList->count());
        $this->assertSame("queue", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "set",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(5, $this->linkedList->count());
        $this->assertSame("set", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "set",
            $this->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(4, $this->linkedList->count());
        $this->assertSame("binary", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "binary",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(3, $this->linkedList->count());
        $this->assertSame("singly", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "singly",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(2, $this->linkedList->count());
        $this->assertSame("map", $this->linkedList->getHead()->getData());
        $this->assertSame(
            "map",
            $this
                ->linkedList
                ->getTail()
                ->getPrevious()
                ->getData()
        );

        $this->linkedList->deleteFirst();

        $this->assertSame(1, $this->linkedList->count());
        $this->assertSame("linkedList", $this->linkedList->getHead()->getData());
        $this->assertSame("linkedList", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteFirst();

        $this->assertSame(0, $this->linkedList->count());
        $this->assertSame(null, $this->linkedList->getHead());
        $this->assertSame(null, $this->linkedList->getTail());

        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->deleteFirst();
    }

    /**
     * @throws LinkedListNodeNotFound
     */
    public function testDeleteLast()
    {
        $this->setUpLinkedList();

        $this->assertSame(10, $this->linkedList->count());
        $this->assertSame("heaps", $this->linkedList->getHead()->getData());
        $this->assertSame("linkedList", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(9, $this->linkedList->count());
        $this->assertSame(
            "doubly",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getData()
        );
        $this->assertSame("map", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(8, $this->linkedList->count());
        $this->assertSame(
            "stack",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("singly", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(7, $this->linkedList->count());
        $this->assertSame(
            "hashMap",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("binary", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(6, $this->linkedList->count());
        $this->assertSame(
            "queue",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("set", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(5, $this->linkedList->count());
        $this->assertSame(
            "queue",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("queue", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(4, $this->linkedList->count());
        $this->assertSame(
            "hashMap",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("hashMap", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(3, $this->linkedList->count());
        $this->assertSame(
            "stack",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getNext()
                ->getData()
        );
        $this->assertSame("stack", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(2, $this->linkedList->count());
        $this->assertSame(
            "doubly",
            $this
                ->linkedList
                ->getHead()
                ->getNext()
                ->getData()
        );
        $this->assertSame("doubly", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(1, $this->linkedList->count());
        $this->assertSame("heaps", $this->linkedList->getHead()->getData());
        $this->assertSame("heaps", $this->linkedList->getTail()->getData());

        $this->linkedList->deleteLast();

        $this->assertSame(0, $this->linkedList->count());
        $this->assertSame(null, $this->linkedList->getHead());
        $this->assertSame(null, $this->linkedList->getTail());

        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->deleteLast();
    }

    public function testAddBeforeHead(): void
    {
        $this->linkedList->addLast("a")->addLast("b");

        $this->linkedList->add("new", 0);

        $this->assertListContains(["new", "a", "b"]);
    }

    public function testAddAfterTail(): void
    {
        $this->linkedList->addLast("a")->addLast("b");

        $this->linkedList->add("new", 1, Order::Asc, false);

        $this->assertListContains(["a", "b", "new"]);
    }

    /**
     * @param string[] $expected
     */
    #[DataProvider('deleteProvider')]
    public function testDelete(int $index, Order $order, array $expected): void
    {
        $this->linkedList->addLast("a")->addLast("b")->addLast("c");

        $this->linkedList->delete($index, $order);

        $this->assertListContains($expected);
    }

    public static function deleteProvider(): array
    {
        return [
            "head" => [0, Order::Asc, ["b", "c"]],
            "middle" => [1, Order::Asc, ["a", "c"]],
            "tail" => [2, Order::Asc, ["a", "b"]],
            "tail in descending order" => [0, Order::Desc, ["a", "b"]],
            "head in descending order" => [2, Order::Desc, ["b", "c"]],
        ];
    }

    public function testDeleteOnlyElement(): void
    {
        $this->linkedList->addLast("a");

        $this->linkedList->delete(0);

        $this->assertListContains([]);
        $this->assertNull($this->linkedList->getHead());
        $this->assertNull($this->linkedList->getTail());
    }

    public function testFindWithNegativeIndex(): void
    {
        $this->linkedList->addLast("a");

        $this->expectException(LinkedListNodeNotFound::class);

        $this->linkedList->find(-1);
    }

    public function testToStringForEmptyList(): void
    {
        $this->assertSame("Head -> NULL\nTail -> NULL", (string) $this->linkedList);
    }

    #[DataProvider('toStringProvider')]
    public function testToString(mixed $data, string $expected): void
    {
        $this->linkedList->addLast($data)->addLast("last");

        $this->assertSame("Head -> $expected\nTail -> last", (string) $this->linkedList);
    }

    public static function toStringProvider(): array
    {
        return [
            "string" => ["foo", "foo"],
            "number" => [25, "25"],
            "stringable object" => [
                new class {
                    public function __toString(): string
                    {
                        return "bar";
                    }
                },
                "bar",
            ],
            "array" => [["foo"], "array"],
            "object" => [new \stdClass(), "stdClass"],
            "closure" => [function () {}, "Closure"],
        ];
    }

    public function testCloneIsIndependent(): void
    {
        $this->linkedList->addLast("b")->addFirst("a")->addLast("c");

        $original = $this->linkedList;
        $all = $original->getAll();

        $this->linkedList = clone $original;
        $this->assertSame($all, $this->linkedList->getAll());

        $this->linkedList->deleteFirst()->addLast("d");
        $this->assertListContains(["b", "c", "d"]);

        $this->linkedList = $original;
        $this->assertListContains(["a", "b", "c"]);
    }

    public function testGetAllForEmpty()
    {
        $this->assertEmpty($this->linkedList->getAll());
    }

    /**
     * Checks the links in both directions, the head, the tail and the count.
     *
     * @param string[] $expected
     */
    private function assertListContains(array $expected): void
    {
        $this->assertSame($expected, array_values($this->linkedList->getAll(Order::Asc)));
        $this->assertSame(array_reverse($expected), array_values($this->linkedList->getAll(Order::Desc)));
        $this->assertSame($expected[0] ?? null, $this->linkedList->getHead()?->getData());
        $this->assertSame($expected[count($expected) - 1] ?? null, $this->linkedList->getTail()?->getData());
        $this->assertSame(count($expected), $this->linkedList->count());
    }

    private function setUpLinkedList()
    {
        $this
            ->linkedList
            ->addFirst("set")
            ->addLast("map")
            ->addFirst("hashMap")
            ->addFirst("stack")
            ->addLast("linkedList")
            ->addFirst("heaps")
            ->add("doubly", 1, Order::Asc, true)
            ->add("singly", 4, Order::Asc, false)
            ->add("binary", 2, Order::Desc, true)
            ->add("queue", 5, Order::Desc, false)
        ;
    }
}
