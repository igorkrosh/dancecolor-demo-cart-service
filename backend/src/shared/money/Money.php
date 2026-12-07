<?php

declare(strict_types=1);

namespace App\shared\money;

final class Money
{
    /**
     * Applies an integer percent to an integer rouble amount, rounding half up.
     */
    public static function percentOf(int $amount, int $percent): int
    {
        return intdiv($amount * $percent + 50, 100);
    }
}
