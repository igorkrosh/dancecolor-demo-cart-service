<?php

declare(strict_types=1);

namespace App\cart;

use RuntimeException;

final class UnknownProductException extends RuntimeException
{
    public function __construct(public readonly string $productId)
    {
        parent::__construct(sprintf('Товар «%s» не найден', $productId));
    }
}
