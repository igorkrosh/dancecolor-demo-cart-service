<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\catalog\Model\DeliveryRules;
use App\delivery\DeliveryService;
use App\delivery\DeliveryType;
use PHPUnit\Framework\TestCase;

final class DeliveryServiceTest extends TestCase
{
    public function testStandardDeliveryIsPaidBelowThreshold(): void
    {
        $cost = (new DeliveryService())->cost(DeliveryType::Standard, 4999, new DeliveryRules(390, 590, 5000));

        self::assertSame(390, $cost->price);
        self::assertFalse($cost->isFree());
    }

    public function testStandardDeliveryIsFreeAtThreshold(): void
    {
        $cost = (new DeliveryService())->cost(DeliveryType::Standard, 5000, new DeliveryRules(390, 590, 5000));

        self::assertSame(0, $cost->price);
        self::assertTrue($cost->isFree());
    }

    public function testExpressDeliveryIsAlwaysPaid(): void
    {
        $service = new DeliveryService();
        $rules = new DeliveryRules(390, 590, 5000);

        self::assertSame(590, $service->cost(DeliveryType::Express, 10000, $rules)->price);
        self::assertSame(590, $service->cost(DeliveryType::Express, 0, $rules)->price);
        self::assertFalse($service->cost(DeliveryType::Express, 10000, $rules)->isFree());
    }
}
