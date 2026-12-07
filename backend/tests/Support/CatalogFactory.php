<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\catalog\Model\Catalog;
use App\catalog\Model\Category;
use App\catalog\Model\DateRange;
use App\catalog\Model\DeliveryRules;
use App\catalog\Model\GiftRule;
use App\catalog\Model\LegalEntity;
use App\catalog\Model\Product;
use App\catalog\Model\PromoCode;
use App\catalog\Model\Promotion;

final class CatalogFactory
{
    /**
     * @param list<Product> $products
     * @param list<Category> $categories
     * @param list<Promotion> $promotions
     * @param list<PromoCode> $promoCodes
     * @param list<LegalEntity>|null $legalEntities
     */
    public static function make(
        array $products,
        array $categories,
        array $promotions = [],
        array $promoCodes = [],
        int $registeredDiscountPercent = 5,
        ?array $legalEntities = null,
    ): Catalog {
        return new Catalog(
            products: $products,
            categories: $categories,
            promotions: $promotions,
            legalEntities: $legalEntities ?? [
                new LegalEntity('sport', 'ООО «СпортПит»'),
                new LegalEntity('merch', 'ООО «Мерч»'),
            ],
            promoCodes: $promoCodes,
            delivery: new DeliveryRules(390, 590, 5000),
            gift: new GiftRule(7000, 'gift'),
            registeredDiscountPercent: $registeredDiscountPercent,
        );
    }

    /**
     * @param list<string> $categoryIds
     */
    public static function product(
        string $id,
        int $price,
        array $categoryIds = ['cat'],
        string $legalEntityId = 'sport',
    ): Product {
        return new Product($id, 'Товар ' . $id, 'Описание ' . $id, $price, $categoryIds, $legalEntityId);
    }

    public static function category(
        string $id,
        ?string $parentId = null,
        bool $hidden = false,
        ?string $name = null,
    ): Category {
        return new Category($id, $name ?? 'Категория ' . $id, $parentId, $hidden);
    }

    public static function promotion(
        string $id,
        string $categoryId,
        int $percent,
        string $from = '2026-01-01',
        string $to = '2026-12-31',
    ): Promotion {
        return new Promotion($id, $categoryId, $percent, DateRange::fromStrings($from, $to));
    }

    public static function promoCode(
        string $code,
        int $percent,
        ?int $minAmount = null,
        string $from = '2026-01-01',
        string $to = '2026-12-31',
    ): PromoCode {
        return new PromoCode($code, $percent, DateRange::fromStrings($from, $to), $minAmount);
    }

    public static function giftProduct(): Product
    {
        return new Product('gift', 'Подарок', 'Подарочный товар', 0, ['gift-category'], 'merch');
    }
}
