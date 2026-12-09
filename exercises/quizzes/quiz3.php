<?php

declare(strict_types=1);

// quiz3
//
// The last one. Orders arrive as JSON from another system:
//
//   [{"id": "A1", "cents": 500, "status": "paid"}, ...]
//
// Finish the import:
//
//  - OrderStatus is a string-backed enum with the cases Open ('open'),
//    Paid ('paid') and Refunded ('refunded')
//  - import_orders() turns the JSON into a list of Order objects. For invalid
//    JSON or an unknown status it throws ImportFailed, with the original
//    exception as the previous one
//  - paid() is a generator that yields only the paid orders
//  - revenue() is the total of the paid orders in cents, using paid()

enum OrderStatus: string
{
    // TODO
}

final class Order
{
    public function __construct(
        public readonly string $id,
        public readonly int $cents,
        public readonly OrderStatus $status,
    ) {
    }
}

final class ImportFailed extends RuntimeException
{
}

/** @return list<Order> */
function import_orders(string $json): array
{
    // TODO
    return [];
}

/**
 * @param iterable<Order> $orders
 * @return Generator<Order>
 */
function paid(iterable $orders): Generator
{
    // TODO
}

/** @param iterable<Order> $orders */
function revenue(iterable $orders): int
{
    // TODO
    return 0;
}

// ---- checks: no need to change anything below this line ----
$orders = import_orders('[
    {"id": "A1", "cents": 500, "status": "paid"},
    {"id": "A2", "cents": 250, "status": "open"},
    {"id": "A3", "cents": 1200, "status": "paid"},
    {"id": "A4", "cents": 700, "status": "refunded"}
]');

assert_same(4, count($orders));
assert_same(OrderStatus::Open, $orders[1]->status);
assert_true(paid($orders) instanceof Generator);
assert_same(['A1', 'A3'], array_map(fn (Order $order): string => $order->id, iterator_to_array(paid($orders), false)));
assert_same(1700, revenue($orders));

assert_throws(ImportFailed::class, fn () => import_orders('{oops'));
try {
    import_orders('[{"id": "B1", "cents": 100, "status": "lost"}]');
    assert_true(false, '  expected: ImportFailed for an unknown status');
} catch (ImportFailed $e) {
    assert_true($e->getPrevious() instanceof ValueError, '  expected: the ValueError from OrderStatus::from() as getPrevious()');
}
