<?php

declare(strict_types=1);

namespace App\catalog\Http;

use App\catalog\Model\Catalog;
use App\catalog\Model\Product;

final class ProductResponse
{
    /**
     * @return array<string, mixed>
     */
    public static function from(Product $product, Catalog $catalog): array
    {
        $firstCategoryId = $product->categoryIds[0] ?? null;
        $category = $firstCategoryId === null ? null : $catalog->category($firstCategoryId);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'category' => $category?->name,
            'category_ids' => $product->categoryIds,
            'legal_entity_id' => $product->legalEntityId,
        ];
    }
}
