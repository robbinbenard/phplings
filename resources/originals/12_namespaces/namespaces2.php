<?php

declare(strict_types=1);

// namespaces2
//
// Two classes with the same short name can't both be imported under that
// name. `use Some\Long\Name as Alias;` imports a class under a name of your
// choosing.

namespace App\Billing {
    final class Invoice
    {
        public function __construct(public readonly int $cents)
        {
        }
    }
}

namespace App\Legacy {
    final class Invoice
    {
        public function __construct(public readonly float $amount)
        {
        }
    }
}

namespace App\Migration {
    use App\Billing\Invoice;
    use App\Legacy\Invoice; // TODO: import this one as LegacyInvoice.

    function migrate(LegacyInvoice $old): Invoice
    {
        return new Invoice((int) round($old->amount * 100));
    }
}

namespace {
    // ---- checks: no need to change anything below this line ----
    $migrated = App\Migration\migrate(new App\Legacy\Invoice(12.5));
    assert_true($migrated instanceof App\Billing\Invoice);
    assert_same(1250, $migrated->cents);
}
