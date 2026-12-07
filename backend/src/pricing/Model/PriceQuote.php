<?php

declare(strict_types=1);

namespace App\pricing\Model;

final class PriceQuote
{
    /**
     * @param list<PricedLine> $lines
     */
    public function __construct(
        public readonly array $lines,
        public readonly int $subtotal,
        public readonly int $discountTotal,
        public readonly int $total,
        public readonly ?PromoResult $promo,
    ) {
    }
}
