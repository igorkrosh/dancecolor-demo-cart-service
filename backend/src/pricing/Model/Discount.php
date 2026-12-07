<?php

declare(strict_types=1);

namespace App\pricing\Model;

final class Discount
{
    public const SOURCE_REGISTERED = 'registered';
    public const SOURCE_CATEGORY = 'category';
    public const SOURCE_PROMO = 'promo';

    public function __construct(
        public readonly string $source,
        public readonly int $percent,
        public readonly string $label,
    ) {
    }
}
