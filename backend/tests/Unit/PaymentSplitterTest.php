<?php

declare(strict_types=1);

namespace App\Tests\Unit;

use App\catalog\Model\LegalEntity;
use App\payment\PaymentSplitter;
use App\Tests\Support\CatalogFactory;
use PHPUnit\Framework\TestCase;

final class PaymentSplitterTest extends TestCase
{
    public function testSplitsGoodsBetweenLegalEntities(): void
    {
        $catalog = CatalogFactory::make([], [], legalEntities: [
            new LegalEntity('sport', 'ООО «СпортПит»'),
            new LegalEntity('merch', 'ООО «Мерч»'),
        ]);

        $result = (new PaymentSplitter())->split($catalog, ['sport' => 5760, 'merch' => 700], 0);

        self::assertSame(6460, $result->total);
        self::assertSame(5760, $result->payments[0]->amount);
        self::assertSame('sport', $result->payments[0]->legalEntity->id);
        self::assertSame(700, $result->payments[1]->amount);
    }

    public function testDistributesDeliveryProportionally(): void
    {
        $catalog = CatalogFactory::make([], [], legalEntities: [
            new LegalEntity('sport', 'ООО «СпортПит»'),
            new LegalEntity('merch', 'ООО «Мерч»'),
        ]);

        $result = (new PaymentSplitter())->split($catalog, ['sport' => 4000, 'merch' => 1000], 390);

        self::assertSame(5390, $result->total);
        self::assertSame(4312, $result->payments[0]->amount);
        self::assertSame(1078, $result->payments[1]->amount);
    }

    public function testRoundingRemainderGoesToLargestPayment(): void
    {
        $catalog = CatalogFactory::make([], [], legalEntities: [
            new LegalEntity('a', 'A'),
            new LegalEntity('b', 'B'),
            new LegalEntity('c', 'C'),
        ]);

        $result = (new PaymentSplitter())->split($catalog, ['a' => 1, 'b' => 1, 'c' => 1], 1);

        self::assertSame(4, $result->total);
        self::assertSame(2, $result->payments[0]->amount);
        self::assertSame(1, $result->payments[1]->amount);
        self::assertSame(1, $result->payments[2]->amount);
    }

    public function testSingleEntityReceivesWholeDelivery(): void
    {
        $catalog = CatalogFactory::make([], [], legalEntities: [new LegalEntity('sport', 'ООО «СпортПит»')]);

        $result = (new PaymentSplitter())->split($catalog, ['sport' => 1000], 390);

        self::assertSame(1390, $result->total);
        self::assertCount(1, $result->payments);
    }

    public function testEntitiesWithoutPayableLinesAreSkipped(): void
    {
        $catalog = CatalogFactory::make([], [], legalEntities: [
            new LegalEntity('sport', 'ООО «СпортПит»'),
            new LegalEntity('merch', 'ООО «Мерч»'),
        ]);

        $result = (new PaymentSplitter())->split($catalog, ['sport' => 1000], 0);

        self::assertCount(1, $result->payments);
        self::assertSame(1000, $result->total);
    }
}
