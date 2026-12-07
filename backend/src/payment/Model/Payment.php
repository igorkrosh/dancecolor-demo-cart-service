<?php

declare(strict_types=1);

namespace App\payment\Model;

use App\catalog\Model\LegalEntity;

final class Payment
{
    public function __construct(
        public readonly LegalEntity $legalEntity,
        public readonly int $amount,
    ) {
    }
}
