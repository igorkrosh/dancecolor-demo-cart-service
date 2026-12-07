<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;
use App\shared\json\InvalidDataException;

final class Product
{
    /**
     * @param list<string> $categoryIds
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $description,
        public readonly int $price,
        public readonly array $categoryIds,
        public readonly string $legalEntityId,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        $categoryIds = Field::stringList($row, 'category_ids');
        if ($categoryIds === []) {
            throw new InvalidDataException('У товара должна быть хотя бы одна категория');
        }

        return new self(
            Field::string($row, 'id'),
            Field::string($row, 'name'),
            Field::string($row, 'description'),
            Field::int($row, 'price', 0),
            $categoryIds,
            Field::string($row, 'legal_entity_id'),
        );
    }
}
