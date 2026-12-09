<?php

declare(strict_types=1);

// namespaces1
//
// Namespaces keep class names from colliding. Normally every file has one
// `namespace App\Something;` line at the top; here two namespaces share a
// file (with braces) so the exercise fits in one place.
//
// A class is looked up in the current namespace unless you import it with
// `use` or write its fully qualified name.

namespace App\Billing {
    final class Invoice
    {
        public function __construct(public readonly int $cents)
        {
        }
    }
}

namespace App\Reports {
    // TODO: this namespace has no class called Invoice. Import the right one.

    function invoice_total(int ...$amounts): int
    {
        $invoice = new Invoice(array_sum($amounts));

        return $invoice->cents;
    }
}

namespace {
    // ---- checks: no need to change anything below this line ----
    assert_same(600, App\Reports\invoice_total(100, 200, 300));
}
