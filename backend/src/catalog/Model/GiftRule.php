<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class GiftRule
{
    public function __construct(
        public readonly int $threshold,
        public readonly string $productId,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::int($row, 'threshold', 0),
            Field::string($row, 'product_id'),
        );
    }
}
