<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\shared\money\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function testAppliesPercent(): void
    {
        self::assertSame(320, Money::percentOf(3200, 10));
        self::assertSame(35, Money::percentOf(700, 5));
    }

    public function testRoundsHalfUp(): void
    {
        self::assertSame(60, Money::percentOf(1199, 5));
        self::assertSame(1, Money::percentOf(1, 50));
        self::assertSame(50, Money::percentOf(1001, 5));
    }

    public function testZeroPercentAndZeroAmount(): void
    {
        self::assertSame(0, Money::percentOf(3200, 0));
        self::assertSame(0, Money::percentOf(0, 10));
    }
}
