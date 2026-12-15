<?php

declare(strict_types=1);

namespace Nanobash\DataStructures\Test;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Nanobash\DataStructures\ListNode;

class ListNodeTest extends TestCase
{
    private $node = null;

    public function setUp(): void
    {
        $this->node = new ListNode(null);
    }

    public function tearDown(): void
    {
        $this->node = null;
    }

    /**
     * @param mixed $data
     */
    #[DataProvider('listNodeProvider')]
    public function testConstructorSetDataGetData($data)
    {
        $this->node = new ListNode($data);

        if ($data === null) {
            $this->assertNull($this->node->getData());
        } else {
            $this->assertNotNull($this->node->getData());
        }

        $this->assertSame($data, $this->node->getData());
    }

    /**
     * @param mixed $data
     */
    #[DataProvider('listNodeProvider')]
    public function testSetDataGetDataAndCount($data)
    {
        $this->node->setData($data);

        if (null === $data) {
            $this->assertNull($this->node->getData());
        } else {
            $this->assertNotNull($this->node->getData());
        }

        $this->assertSame($data, $this->node->getData());
        $this->assertSame(1, $this->node->getOrderIndex());
    }

    public function testSetNext()
    {
        $newNode = new ListNode("foo");

        $this->node->setNext($newNode);

        $this->assertSame("foo", $this->node->getNext()->getData());
    }

    public function testSetPrevious()
    {
        $newNode = new ListNode("bar");

        $this->node->setPrevious($newNode);

        $this->assertSame("bar", $this->node->getPrevious()->getData());
    }

    public function testSetInsertOrderIndex()
    {
        $this->node->setOrderIndex(9);

        $this->assertSame(9, $this->node->getOrderIndex());
    }

    public static function listNodeProvider(): array
    {
        return [
            [function () {return new \stdClass();}],
            [null],
            [25],
            ["foo"],
            [true],
            [0],
            [''],
            [40.404],
            [[]],
        ];
    }
}
