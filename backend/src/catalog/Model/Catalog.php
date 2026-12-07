<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;
use App\shared\json\InvalidDataException;

final class Catalog
{
    /**
     * @param list<Product> $products
     * @param list<Category> $categories
     * @param list<Promotion> $promotions
     * @param list<LegalEntity> $legalEntities
     * @param list<PromoCode> $promoCodes
     */
    public function __construct(
        public readonly array $products,
        public readonly array $categories,
        public readonly array $promotions,
        public readonly array $legalEntities,
        public readonly array $promoCodes,
        public readonly DeliveryRules $delivery,
        public readonly GiftRule $gift,
        public readonly int $registeredDiscountPercent,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $catalog = new self(
            self::mapRows($data, 'products', Product::fromArray(...)),
            self::mapRows($data, 'categories', Category::fromArray(...)),
            self::mapRows($data, 'promotions', Promotion::fromArray(...)),
            self::mapRows($data, 'legal_entities', LegalEntity::fromArray(...)),
            self::mapRows($data, 'promo_codes', PromoCode::fromArray(...)),
            DeliveryRules::fromArray(Field::object($data, 'delivery')),
            GiftRule::fromArray(Field::object($data, 'gift')),
            Field::int($data, 'registered_discount_percent', 0, 100),
        );
        $catalog->validate();

        return $catalog;
    }

    public function product(string $id): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }

        return null;
    }

    public function category(string $id): ?Category
    {
        foreach ($this->categories as $category) {
            if ($category->id === $id) {
                return $category;
            }
        }

        return null;
    }

    public function legalEntity(string $id): ?LegalEntity
    {
        foreach ($this->legalEntities as $legalEntity) {
            if ($legalEntity->id === $id) {
                return $legalEntity;
            }
        }

        return null;
    }

    public function promoCode(string $code): ?PromoCode
    {
        $needle = mb_strtoupper($code);
        foreach ($this->promoCodes as $promoCode) {
            if (mb_strtoupper($promoCode->code) === $needle) {
                return $promoCode;
            }
        }

        return null;
    }

    /**
     * The category itself followed by its ancestors.
     *
     * @return list<Category>
     */
    public function ancestry(string $categoryId): array
    {
        $chain = [];
        $seen = [];
        $current = $this->category($categoryId);
        while ($current !== null && !isset($seen[$current->id])) {
            $seen[$current->id] = true;
            $chain[] = $current;
            $current = $current->parentId === null ? null : $this->category($current->parentId);
        }

        return $chain;
    }

    private function validate(): void
    {
        self::assertUnique(array_map(static fn (Product $item): string => $item->id, $this->products), 'товаров');
        self::assertUnique(array_map(static fn (Category $item): string => $item->id, $this->categories), 'категорий');
        self::assertUnique(array_map(static fn (LegalEntity $item): string => $item->id, $this->legalEntities), 'юрлиц');
        self::assertUnique(array_map(static fn (Promotion $item): string => $item->id, $this->promotions), 'акций');
        self::assertUnique(array_map(static fn (PromoCode $item): string => $item->code, $this->promoCodes), 'промокодов');

        foreach ($this->categories as $category) {
            if ($category->parentId !== null && $this->category($category->parentId) === null) {
                throw new InvalidDataException(sprintf('Родительская категория "%s" не найдена', $category->parentId));
            }

            $seen = [];
            $current = $category;
            while ($current !== null) {
                if (isset($seen[$current->id])) {
                    throw new InvalidDataException(sprintf('Цикл в категориях у "%s"', $category->id));
                }
                $seen[$current->id] = true;
                $current = $current->parentId === null ? null : $this->category($current->parentId);
            }
        }

        foreach ($this->products as $product) {
            foreach ($product->categoryIds as $categoryId) {
                if ($this->category($categoryId) === null) {
                    throw new InvalidDataException(sprintf('Категория "%s" товара "%s" не найдена', $categoryId, $product->id));
                }
            }
            if ($this->legalEntity($product->legalEntityId) === null) {
                throw new InvalidDataException(sprintf('Юрлицо "%s" товара "%s" не найдено', $product->legalEntityId, $product->id));
            }
        }

        foreach ($this->promotions as $promotion) {
            if ($this->category($promotion->categoryId) === null) {
                throw new InvalidDataException(sprintf('Категория "%s" акции "%s" не найдена', $promotion->categoryId, $promotion->id));
            }
        }

        if ($this->product($this->gift->productId) === null) {
            throw new InvalidDataException(sprintf('Товар-подарок "%s" не найден', $this->gift->productId));
        }
    }

    /**
     * @param list<string> $ids
     */
    private static function assertUnique(array $ids, string $what): void
    {
        if (count($ids) !== count(array_unique($ids))) {
            throw new InvalidDataException(sprintf('Идентификаторы %s должны быть уникальны', $what));
        }
    }

    /**
     * @template T of object
     * @param array<string, mixed> $data
     * @param callable(array<string, mixed>): T $mapper
     * @return list<T>
     */
    private static function mapRows(array $data, string $key, callable $mapper): array
    {
        $items = [];
        foreach (Field::rows($data, $key) as $row) {
            $items[] = $mapper($row);
        }

        return $items;
    }
}
