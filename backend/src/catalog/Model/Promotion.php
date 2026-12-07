<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class Promotion
{
    public function __construct(
        public readonly string $id,
        public readonly string $categoryId,
        public readonly int $percent,
        public readonly DateRange $period,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::string($row, 'id'),
            Field::string($row, 'category_id'),
            Field::int($row, 'percent', 1, 100),
            DateRange::fromStrings(Field::string($row, 'starts_at'), Field::string($row, 'ends_at')),
        );
    }
}
