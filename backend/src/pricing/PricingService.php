<?php

declare(strict_types=1);

namespace App\pricing;

use App\catalog\Model\Catalog;
use App\catalog\Model\Product;
use App\catalog\Model\PromoCode;
use App\pricing\Model\Discount;
use App\pricing\Model\PricedLine;
use App\pricing\Model\PriceQuote;
use App\pricing\Model\PricingLine;
use App\pricing\Model\PromoResult;
use App\shared\money\Money;
use DateTimeImmutable;

final class PricingService
{
    /**
     * @param list<PricingLine> $lines
     */
    public function quote(
        Catalog $catalog,
        array $lines,
        bool $registered,
        ?string $promoCode,
        DateTimeImmutable $now,
    ): PriceQuote {
        $today = $now->format('Y-m-d');
        $subtotal = 0;
        $linesA = [];
        foreach ($lines as $line) {
            $base = $line->product->price * $line->quantity;
            $subtotal += $base;
            $discount = $this->bestLineDiscount($catalog, $line->product, $registered, $today);
            $linesA[] = self::createLine($line->product, $line->quantity, $base, $discount);
        }

        $promo = null;
        if ($promoCode !== null && trim($promoCode) !== '') {
            $promo = $this->validatePromo($catalog, $promoCode, $subtotal, $today);
        }

        if ($promo === null) {
            $total = self::sumTotals($linesA);

            return new PriceQuote($linesA, $subtotal, $subtotal - $total, $total, null);
        }

        $promoDiscount = new Discount(
            Discount::SOURCE_PROMO,
            $promo->percent,
            sprintf('Промокод %s · %d%%', $promo->code, $promo->percent),
        );
        $linesB = [];
        foreach ($lines as $line) {
            $base = $line->product->price * $line->quantity;
            $linesB[] = self::createLine($line->product, $line->quantity, $base, $promoDiscount);
        }

        $totalA = self::sumTotals($linesA);
        $totalB = self::sumTotals($linesB);
        if ($totalB < $totalA) {
            return new PriceQuote(
                $linesB,
                $subtotal,
                $subtotal - $totalB,
                $totalB,
                new PromoResult($promo->code, true),
            );
        }

        return new PriceQuote(
            $linesA,
            $subtotal,
            $subtotal - $totalA,
            $totalA,
            new PromoResult($promo->code, false, PromoResult::REASON_LESS_PROFITABLE),
        );
    }

    private function bestLineDiscount(
        Catalog $catalog,
        Product $product,
        bool $registered,
        string $today,
    ): ?Discount {
        $best = null;
        if ($registered && $catalog->registeredDiscountPercent > 0) {
            $percent = $catalog->registeredDiscountPercent;
            $best = new Discount(Discount::SOURCE_REGISTERED, $percent, sprintf('Скидка покупателя · %d%%', $percent));
        }

        $categoryDiscount = $this->bestCategoryDiscount($catalog, $product, $today);
        if ($categoryDiscount !== null && ($best === null || $categoryDiscount->percent >= $best->percent)) {
            $best = $categoryDiscount;
        }

        return $best;
    }

    private function bestCategoryDiscount(Catalog $catalog, Product $product, string $today): ?Discount
    {
        $best = null;
        foreach ($product->categoryIds as $categoryId) {
            foreach ($catalog->ancestry($categoryId) as $category) {
                if ($category->hidden) {
                    continue;
                }
                foreach ($catalog->promotions as $promotion) {
                    if ($promotion->categoryId !== $category->id || !$promotion->period->contains($today)) {
                        continue;
                    }
                    if ($best === null || $promotion->percent > $best->percent) {
                        $best = new Discount(
                            Discount::SOURCE_CATEGORY,
                            $promotion->percent,
                            sprintf('Акция «%s» · %d%%', $category->name, $promotion->percent),
                        );
                    }
                }
            }
        }

        return $best;
    }

    private function validatePromo(Catalog $catalog, string $code, int $subtotal, string $today): PromoCode
    {
        $trimmed = trim($code);
        $promoCode = $catalog->promoCode($trimmed);
        if ($promoCode === null) {
            throw new PromoCodeException(PromoCodeError::Invalid, sprintf('Промокод «%s» не найден', $trimmed));
        }
        if (!$promoCode->period->contains($today)) {
            throw new PromoCodeException(PromoCodeError::Expired, sprintf('Срок действия промокода «%s» истёк', $trimmed));
        }
        if ($promoCode->minAmount !== null && $subtotal < $promoCode->minAmount) {
            throw new PromoCodeException(
                PromoCodeError::MinAmount,
                sprintf('Минимальная сумма для промокода — %d ₽', $promoCode->minAmount),
            );
        }

        return $promoCode;
    }

    private static function createLine(Product $product, int $quantity, int $base, ?Discount $discount): PricedLine
    {
        $discountAmount = $discount === null ? 0 : Money::percentOf($base, $discount->percent);

        return new PricedLine($product, $quantity, $base, $discount, $discountAmount, $base - $discountAmount);
    }

    /**
     * @param list<PricedLine> $lines
     */
    private static function sumTotals(array $lines): int
    {
        $total = 0;
        foreach ($lines as $line) {
            $total += $line->total;
        }

        return $total;
    }
}
