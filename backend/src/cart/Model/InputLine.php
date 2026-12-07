<?php

declare(strict_types=1);

namespace App\cart\Model;

final class InputLine
{
    public function __construct(
        public readonly string $productId,
        public readonly int $quantity,
    ) {
    }
}
