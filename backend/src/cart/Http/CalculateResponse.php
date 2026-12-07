<?php

declare(strict_types=1);

namespace App\cart\Http;

use App\cart\Model\CartTotal;
use App\catalog\Http\ProductResponse;
use App\catalog\Model\Catalog;
use App\pricing\Model\Discount;
use App\pricing\Model\PricedLine;
use App\pricing\Model\PromoResult;

final class CalculateResponse
{
    /**
     * @return array<string, mixed>
     */
    public static function from(CartTotal $cart, Catalog $catalog): array
    {
        $items = [];
        foreach ($cart->quote->lines as $line) {
            $items[] = [
                'product' => ProductResponse::from($line->product, $catalog),
                'quantity' => $line->quantity,
                'base' => $line->base,
                'discount' => self::discount($line),
                'discount_amount' => $line->discountAmount,
                'total' => $line->total,
            ];
        }

        return [
            'items' => $items,
            'subtotal' => $cart->quote->subtotal,
            'discount_total' => $cart->quote->discountTotal,
            'promo' => self::promo($cart->quote->promo),
            'delivery' => [
                'type' => $cart->delivery->type->value,
                'price' => $cart->delivery->price,
                'free' => $cart->delivery->isFree(),
            ],
            'gift' => $cart->gift === null ? null : [
                'threshold' => $cart->giftThreshold,
                'product' => ProductResponse::from($cart->gift, $catalog),
            ],
            'total' => $cart->total,
            'payments' => self::payments($cart),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function discount(PricedLine $line): ?array
    {
        if (!$line->discount instanceof Discount) {
            return null;
        }

        return [
            'source' => $line->discount->source,
            'percent' => $line->discount->percent,
            'label' => $line->discount->label,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function promo(?PromoResult $promo): ?array
    {
        if ($promo === null) {
            return null;
        }

        $data = [
            'code' => $promo->code,
            'applied' => $promo->applied,
        ];
        if ($promo->reason !== null) {
            $data['reason'] = $promo->reason;
        }

        return $data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function payments(CartTotal $cart): array
    {
        $payments = [];
        foreach ($cart->payment->payments as $payment) {
            $payments[] = [
                'legal_entity_id' => $payment->legalEntity->id,
                'legal_entity_name' => $payment->legalEntity->name,
                'amount' => $payment->amount,
            ];
        }

        return $payments;
    }
}
