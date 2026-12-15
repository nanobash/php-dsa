# PHP Data Structures

[![CI](https://github.com/nanobash/php-dsa/actions/workflows/ci.yaml/badge.svg?branch=master)](https://github.com/nanobash/php-dsa/actions/workflows/ci.yaml)
![PHP 8.5+](https://img.shields.io/badge/PHP-8.5%2B-777BB4?logo=php&logoColor=white)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Classic data structures written in modern PHP, with strict types, no runtime dependencies and a full test suite.

| Structure | Description |
|---|---|
| [`Stack`](src/Stack.php) | Last in, first out (LIFO) |
| [`Queue`](src/Queue.php) | First in, first out (FIFO), built on `LinkedList` |
| [`LinkedList`](src/LinkedList.php) | Doubly linked list, readable from either end |

## Getting started

You need PHP 8.5 or newer and [Composer](https://getcomposer.org).

```bash
git clone https://github.com/nanobash/php-dsa.git
cd php-dsa
composer install
```

## Usage

### Stack

```php
use Nanobash\DataStructures\Stack;

$stack = new Stack(['a', 'b']);
$stack->push('c');

$stack->peek();   // 'c'
$stack->pop();    // 'c'
count($stack);    // 2

foreach ($stack->lifoGenerator() as $item) {
    echo $item;   // prints "ba"
}
```

### Queue

```php
use Nanobash\DataStructures\Queue;

$queue = new Queue(['a', 'b']);
$queue->enqueue('c');

$queue->peek();      // 'a'
$queue->dequeue();   // 'a'
count($queue);       // 2

foreach ($queue->fifoGenerator() as $item) {
    echo $item;      // prints "bc"
}
```

`pop()`, `dequeue()` and `peek()` return `null` when there is nothing left.

### LinkedList

```php
use Nanobash\DataStructures\LinkedList;
use Nanobash\DataStructures\Order;

$list = new LinkedList(['b', 'd']);

$list->addFirst('a');
$list->addLast('e');
$list->add('c', 2);                      // insert before index 2

$list->find(2)->getData();               // 'c'
$list->find(0, Order::Desc)->getData();  // 'e', counted from the tail

$list->delete(0);

array_values($list->getAll());             // ['b', 'c', 'd', 'e']
array_values($list->getAll(Order::Desc));  // ['e', 'd', 'c', 'b']
```

- `getAll()` keys each value by the order in which it was added. Use `array_values()` if you only need the values.
- An index that doesn't exist throws `LinkedListNodeNotFound`.

## Complexity

| Operation | Stack | Queue | LinkedList |
|---|---|---|---|
| Add at the end | `push` O(1) | `enqueue` O(1) | `addLast` O(1) |
| Add at the front | – | – | `addFirst` O(1) |
| Remove from the end | `pop` O(1) | – | `deleteLast` O(1) |
| Remove from the front | – | `dequeue` O(1) | `deleteFirst` O(1) |
| Read the next item | `peek` O(1) | `peek` O(1) | – |
| Find, add or delete by index | – | – | O(n) |
| Count | O(1) | O(1) | O(1) |

- `Stack` stores its items in an array. `push` is amortized O(1), because PHP sometimes has to grow that array.
- `Queue` stores its items in a `LinkedList`. Removing the first item from an array is O(n), because PHP moves all the others down by one. The tradeoff is more memory, since every item needs its own node.

Compare the contents of two queues or lists with `getSequenceItems()` or `getAll()`, not `==`. PHP can't compare objects that link to each other in both directions.

## Design

```mermaid
classDiagram
    direction TB

    class AbstractOrderedObjectSequence {
        <<abstract>>
        +peek()* mixed
        +addItems(array items)
        +getSequenceItems()* array
        +isEmpty() bool
        +count()* int
    }
    class Stack {
        -array items
        +push(mixed item)
        +pop() mixed
        +peek() mixed
        +lifoGenerator() Generator
    }
    class Queue {
        -LinkedList items
        +enqueue(mixed item)
        +dequeue() mixed
        +peek() mixed
        +fifoGenerator() Generator
    }
    class LinkedList {
        -ListNode head
        -ListNode tail
        +addFirst(mixed data)
        +addLast(mixed data)
        +add(mixed data, int index, Order order, bool before)
        +deleteFirst()
        +deleteLast()
        +delete(int index, Order order)
        +find(int index, Order order) ListNode
        +getAll(Order order) array
        +count() int
    }
    class ListNode {
        -mixed data
        -ListNode next
        -ListNode previous
        +getData() mixed
        +getNext() ListNode
        +getPrevious() ListNode
    }
    class Order {
        <<enumeration>>
        Asc
        Desc
    }

    AbstractOrderedObjectSequence <|-- Stack
    AbstractOrderedObjectSequence <|-- Queue
    Queue *-- LinkedList : stores items in
    LinkedList o-- ListNode : contains
    LinkedList ..> Order : uses
```

Each structure also implements its own interface from [`src/Interfaces`](src/Interfaces), left out of the diagram to keep it readable.

## Tests

```bash
vendor/bin/phpunit
```

[CI](.github/workflows/ci.yaml) runs the suite on PHP 8.5 and 8.6 for every push and pull request.

## License

[MIT](LICENSE)
