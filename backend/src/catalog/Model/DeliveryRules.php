<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class DeliveryRules
{
    public function __construct(
        public readonly int $standardPrice,
        public readonly int $expressPrice,
        public readonly int $freeFrom,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::int($row, 'standard_price', 0),
            Field::int($row, 'express_price', 0),
            Field::int($row, 'free_from', 0),
        );
    }
}
