<?php

declare(strict_types=1);

namespace App\cart\Model;

use App\catalog\Model\Product;
use App\delivery\Model\DeliveryCost;
use App\payment\Model\PaymentResult;
use App\pricing\Model\PriceQuote;

final class CartTotal
{
    public function __construct(
        public readonly PriceQuote $quote,
        public readonly DeliveryCost $delivery,
        public readonly ?Product $gift,
        public readonly int $giftThreshold,
        public readonly PaymentResult $payment,
        public readonly int $total,
    ) {
    }
}
