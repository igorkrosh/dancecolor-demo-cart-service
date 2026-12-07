<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class PromoCode
{
    public function __construct(
        public readonly string $code,
        public readonly int $percent,
        public readonly DateRange $period,
        public readonly ?int $minAmount,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::string($row, 'code'),
            Field::int($row, 'percent', 1, 100),
            DateRange::fromStrings(Field::string($row, 'starts_at'), Field::string($row, 'ends_at')),
            Field::nullableInt($row, 'min_amount', 0),
        );
    }
}
