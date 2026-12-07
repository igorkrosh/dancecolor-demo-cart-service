<?php

declare(strict_types=1);

namespace App\catalog\Http;

use App\catalog\Model\Catalog;
use App\catalog\Model\PromoCode;

final class CatalogResponse
{
    /**
     * @return array<string, mixed>
     */
    public static function from(Catalog $catalog): array
    {
        $products = [];
        foreach ($catalog->products as $product) {
            if ($product->id === $catalog->gift->productId) {
                continue;
            }
            $products[] = ProductResponse::from($product, $catalog);
        }

        $categories = [];
        foreach ($catalog->categories as $category) {
            if ($category->hidden) {
                continue;
            }
            $categories[] = [
                'id' => $category->id,
                'name' => $category->name,
                'parent_id' => $category->parentId,
            ];
        }

        $promoCodes = array_map(
            static fn (PromoCode $promoCode): array => [
                'code' => $promoCode->code,
                'percent' => $promoCode->percent,
                'min_amount' => $promoCode->minAmount,
            ],
            $catalog->promoCodes,
        );

        $giftProduct = $catalog->product($catalog->gift->productId);

        return [
            'products' => $products,
            'categories' => $categories,
            'promo_codes' => $promoCodes,
            'delivery' => [
                [
                    'type' => 'standard',
                    'price' => $catalog->delivery->standardPrice,
                    'free_from' => $catalog->delivery->freeFrom,
                ],
                [
                    'type' => 'express',
                    'price' => $catalog->delivery->expressPrice,
                    'free_from' => null,
                ],
            ],
            'gift' => [
                'threshold' => $catalog->gift->threshold,
                'product' => $giftProduct === null ? null : ProductResponse::from($giftProduct, $catalog),
            ],
        ];
    }
}
