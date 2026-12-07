<?php

declare(strict_types=1);

namespace App\pricing\Model;

use App\catalog\Model\Product;

final class PricingLine
{
    public function __construct(
        public readonly Product $product,
        public readonly int $quantity,
    ) {
    }
}
