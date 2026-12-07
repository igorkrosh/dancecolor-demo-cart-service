<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\pricing\Model\Discount;
use App\pricing\Model\PricingLine;
use App\pricing\Model\PromoResult;
use App\pricing\PricingService;
use App\pricing\PromoCodeError;
use App\pricing\PromoCodeException;
use App\Tests\Support\CatalogFactory;
use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;

final class PricingServiceTest extends TestCase
{
    private PricingService $pricing;

    protected function setUp(): void
    {
        $this->pricing = new PricingService();
    }

    public function testGuestGetsNoLineDiscount(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 2)], false, null, self::now());

        self::assertSame(2000, $quote->subtotal);
        self::assertSame(0, $quote->discountTotal);
        self::assertSame(2000, $quote->total);
        self::assertNull($quote->lines[0]->discount);
        self::assertNull($quote->promo);
    }

    public function testRegisteredCustomerGetsFivePercent(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1001)],
            [CatalogFactory::category('cat')],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], true, null, self::now());

        self::assertSame(50, $quote->lines[0]->discountAmount);
        self::assertSame(951, $quote->total);
        self::assertSame(Discount::SOURCE_REGISTERED, $quote->lines[0]->discount?->source);
    }

    public function testCategoryPromotionBeatsRegisteredDiscount(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 10)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], true, null, self::now());

        self::assertSame(900, $quote->total);
        $discount = $quote->lines[0]->discount;
        self::assertInstanceOf(Discount::class, $discount);
        self::assertSame(Discount::SOURCE_CATEGORY, $discount->source);
        self::assertSame(10, $discount->percent);
    }

    public function testPromotionOnParentCategoryAppliesToChild(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000, ['protein'])],
            [
                CatalogFactory::category('nutrition', name: 'Питание'),
                CatalogFactory::category('protein', 'nutrition'),
            ],
            [CatalogFactory::promotion('promo', 'nutrition', 10)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, null, self::now());

        self::assertSame(900, $quote->total);
        self::assertSame('Акция «Питание» · 10%', $quote->lines[0]->discount?->label);
    }

    public function testHiddenCategoryPromotionIsIgnored(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000, ['hidden'])],
            [CatalogFactory::category('hidden', hidden: true)],
            [CatalogFactory::promotion('promo', 'hidden', 50)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, null, self::now());

        self::assertSame(1000, $quote->total);
        self::assertNull($quote->lines[0]->discount);
    }

    public function testVisibleParentPromotionStillAppliesToHiddenChild(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000, ['child'])],
            [
                CatalogFactory::category('parent'),
                CatalogFactory::category('child', 'parent', true),
            ],
            [CatalogFactory::promotion('promo', 'parent', 10)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, null, self::now());

        self::assertSame(900, $quote->total);
    }

    public function testProductInSeveralCategoriesTakesMaxPercentNotSum(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000, ['a', 'b'])],
            [CatalogFactory::category('a'), CatalogFactory::category('b')],
            [
                CatalogFactory::promotion('promo-a', 'a', 10),
                CatalogFactory::promotion('promo-b', 'b', 20),
            ],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, null, self::now());

        self::assertSame(800, $quote->total);
        self::assertSame(20, $quote->lines[0]->discount?->percent);
    }

    public function testEqualRegisteredAndCategoryDiscountPrefersCategory(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 5)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], true, null, self::now());

        self::assertSame(Discount::SOURCE_CATEGORY, $quote->lines[0]->discount?->source);
    }

    public function testCheaperPromoCodeIsApplied(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            promoCodes: [CatalogFactory::promoCode('SAVE10', 10)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'SAVE10', self::now());

        self::assertSame(900, $quote->total);
        self::assertSame(Discount::SOURCE_PROMO, $quote->lines[0]->discount?->source);
        $promo = $quote->promo;
        self::assertInstanceOf(PromoResult::class, $promo);
        self::assertTrue($promo->applied);
        self::assertNull($promo->reason);
    }

    public function testLessProfitablePromoCodeIsReportedButNotApplied(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 10)],
            [CatalogFactory::promoCode('SAVE5', 5)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'SAVE5', self::now());

        self::assertSame(900, $quote->total);
        self::assertSame(Discount::SOURCE_CATEGORY, $quote->lines[0]->discount?->source);
        $promo = $quote->promo;
        self::assertInstanceOf(PromoResult::class, $promo);
        self::assertFalse($promo->applied);
        self::assertSame(PromoResult::REASON_LESS_PROFITABLE, $promo->reason);
    }

    public function testEqualPromoAndLineTotalsPrefersLineDiscounts(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 10)],
            [CatalogFactory::promoCode('SAVE10', 10)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'SAVE10', self::now());

        self::assertSame(900, $quote->total);
        self::assertSame(Discount::SOURCE_CATEGORY, $quote->lines[0]->discount?->source);
        self::assertFalse($quote->promo?->applied);
    }

    public function testUnknownPromoCodeIsRejected(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
        );

        try {
            $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'NOPE', self::now());
            self::fail('Ожидалось исключение для неизвестного промокода');
        } catch (PromoCodeException $exception) {
            self::assertSame(PromoCodeError::Invalid, $exception->error);
        }
    }

    public function testExpiredPromoCodeIsRejected(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            promoCodes: [CatalogFactory::promoCode('OLD', 10, to: '2026-06-14')],
        );

        try {
            $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'OLD', self::now());
            self::fail('Ожидалось исключение для просроченного промокода');
        } catch (PromoCodeException $exception) {
            self::assertSame(PromoCodeError::Expired, $exception->error);
        }
    }

    public function testMinimumAmountUsesPreDiscountSubtotal(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 10)],
            [CatalogFactory::promoCode('SAVE20', 20, 1000)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'SAVE20', self::now());

        self::assertTrue($quote->promo?->applied);
        self::assertSame(800, $quote->total);
    }

    public function testPromoMinimumAmountFailure(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 999)],
            [CatalogFactory::category('cat')],
            promoCodes: [CatalogFactory::promoCode('SAVE20', 20, 1000)],
        );

        try {
            $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'SAVE20', self::now());
            self::fail('Ожидалось исключение для минимальной суммы');
        } catch (PromoCodeException $exception) {
            self::assertSame(PromoCodeError::MinAmount, $exception->error);
        }
    }

    public function testPromoDateBoundariesAreInclusive(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1000)],
            [CatalogFactory::category('cat')],
            promoCodes: [CatalogFactory::promoCode('TODAY', 10, from: '2026-06-15', to: '2026-06-15')],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, 'TODAY', self::now());

        self::assertTrue($quote->promo?->applied);
        self::assertSame(900, $quote->total);
    }

    public function testLineDiscountIsRoundedPerLine(): void
    {
        $catalog = CatalogFactory::make(
            [CatalogFactory::product('p1', 1199)],
            [CatalogFactory::category('cat')],
            [CatalogFactory::promotion('promo', 'cat', 5)],
        );

        $quote = $this->pricing->quote($catalog, [new PricingLine($catalog->products[0], 1)], false, null, self::now());

        self::assertSame(60, $quote->lines[0]->discountAmount);
        self::assertSame(1139, $quote->total);
    }

    private static function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-06-15 12:00:00', new DateTimeZone('Europe/Moscow'));
    }
}
