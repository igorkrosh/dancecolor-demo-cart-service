<?php

declare(strict_types=1);

namespace App\cart;

use App\cart\Model\CalculateInput;
use App\cart\Model\CartTotal;
use App\catalog\Model\Catalog;
use App\delivery\DeliveryService;
use App\payment\PaymentSplitter;
use App\pricing\Model\PricingLine;
use App\pricing\PricingService;
use DateTimeImmutable;

final class CartCalculator
{
    public function __construct(
        private readonly PricingService $pricing,
        private readonly DeliveryService $delivery,
        private readonly PaymentSplitter $payments,
    ) {
    }

    public function calculate(
        Catalog $catalog,
        CalculateInput $input,
        bool $registered,
        DateTimeImmutable $now,
    ): CartTotal {
        $pricingLines = [];
        foreach ($input->lines as $line) {
            $product = $catalog->product($line->productId);
            if ($product === null) {
                throw new UnknownProductException($line->productId);
            }
            $pricingLines[] = new PricingLine($product, $line->quantity);
        }

        $quote = $this->pricing->quote($catalog, $pricingLines, $registered, $input->promoCode, $now);
        $delivery = $this->delivery->cost($input->deliveryType, $quote->total, $catalog->delivery);

        $lineTotalsByLegalEntity = [];
        foreach ($quote->lines as $line) {
            $legalEntityId = $line->product->legalEntityId;
            $lineTotalsByLegalEntity[$legalEntityId] = ($lineTotalsByLegalEntity[$legalEntityId] ?? 0) + $line->total;
        }
        $payment = $this->payments->split($catalog, $lineTotalsByLegalEntity, $delivery->price);

        $gift = null;
        if ($quote->total >= $catalog->gift->threshold) {
            $gift = $catalog->product($catalog->gift->productId);
        }

        return new CartTotal(
            $quote,
            $delivery,
            $gift,
            $catalog->gift->threshold,
            $payment,
            $quote->total + $delivery->price,
        );
    }
}
