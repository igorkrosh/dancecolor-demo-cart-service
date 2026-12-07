<?php

declare(strict_types=1);

namespace App\payment\Model;

final class PaymentResult
{
    /**
     * @param list<Payment> $payments
     */
    public function __construct(
        public readonly array $payments,
        public readonly int $total,
    ) {
    }
}
