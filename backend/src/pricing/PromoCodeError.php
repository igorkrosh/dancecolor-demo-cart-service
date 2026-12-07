<?php

declare(strict_types=1);

namespace App\pricing;

enum PromoCodeError: string
{
    case Invalid = 'promo_code_invalid';
    case Expired = 'promo_code_expired';
    case MinAmount = 'promo_code_min_amount';
}
