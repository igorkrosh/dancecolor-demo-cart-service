<?php

declare(strict_types=1);

namespace App\payment;

use App\catalog\Model\Catalog;
use App\payment\Model\Payment;
use App\payment\Model\PaymentResult;

final class PaymentSplitter
{
    /**
     * Splits discounted goods and delivery between the legal entities.
     *
     * @param array<string, int> $lineTotalsByLegalEntity
     */
    public function split(Catalog $catalog, array $lineTotalsByLegalEntity, int $deliveryPrice): PaymentResult
    {
        $goodsTotal = 0;
        foreach ($lineTotalsByLegalEntity as $amount) {
            $goodsTotal += $amount;
        }

        $deliveryShares = [];
        if ($deliveryPrice > 0) {
            if ($goodsTotal > 0) {
                $allocated = 0;
                foreach ($lineTotalsByLegalEntity as $legalEntityId => $goods) {
                    $share = intdiv(2 * $deliveryPrice * $goods + $goodsTotal, 2 * $goodsTotal);
                    $deliveryShares[$legalEntityId] = $share;
                    $allocated += $share;
                }

                $remainder = $deliveryPrice - $allocated;
                if ($remainder !== 0) {
                    $largest = self::largestKey($lineTotalsByLegalEntity);
                    if ($largest !== null) {
                        $deliveryShares[$largest] = ($deliveryShares[$largest] ?? 0) + $remainder;
                    }
                }
            } else {
                $first = array_key_first($lineTotalsByLegalEntity);
                if ($first !== null) {
                    $deliveryShares[$first] = $deliveryPrice;
                }
            }
        }

        $payments = [];
        $total = 0;
        foreach ($catalog->legalEntities as $legalEntity) {
            $amount = ($lineTotalsByLegalEntity[$legalEntity->id] ?? 0) + ($deliveryShares[$legalEntity->id] ?? 0);
            if ($amount <= 0) {
                continue;
            }
            $payments[] = new Payment($legalEntity, $amount);
            $total += $amount;
        }

        return new PaymentResult($payments, $total);
    }

    /**
     * @param array<string, int> $values
     */
    private static function largestKey(array $values): ?string
    {
        $largestKey = null;
        $largestValue = PHP_INT_MIN;
        foreach ($values as $key => $value) {
            if ($largestKey === null || $value > $largestValue) {
                $largestKey = $key;
                $largestValue = $value;
            }
        }

        return $largestKey;
    }
}
