<?php

declare(strict_types=1);

namespace App\pricing\Model;

final class PromoResult
{
    public const REASON_LESS_PROFITABLE = 'less_profitable';

    public function __construct(
        public readonly string $code,
        public readonly bool $applied,
        public readonly ?string $reason = null,
    ) {
    }
}
