<?php

declare(strict_types=1);

namespace App\delivery\Model;

use App\delivery\DeliveryType;

final class DeliveryCost
{
    public function __construct(
        public readonly DeliveryType $type,
        public readonly int $price,
    ) {
    }

    public function isFree(): bool
    {
        return $this->price === 0;
    }
}
