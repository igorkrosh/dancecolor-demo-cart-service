<?php

declare(strict_types=1);

namespace App\pricing\Model;

use App\catalog\Model\Product;

final class PricedLine
{
    public function __construct(
        public readonly Product $product,
        public readonly int $quantity,
        public readonly int $base,
        public readonly ?Discount $discount,
        public readonly int $discountAmount,
        public readonly int $total,
    ) {
    }
}
