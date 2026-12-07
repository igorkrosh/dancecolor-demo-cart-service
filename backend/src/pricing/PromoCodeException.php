<?php

declare(strict_types=1);

namespace App\pricing;

use RuntimeException;

final class PromoCodeException extends RuntimeException
{
    public function __construct(
        public readonly PromoCodeError $error,
        string $message,
    ) {
        parent::__construct($message);
    }
}
