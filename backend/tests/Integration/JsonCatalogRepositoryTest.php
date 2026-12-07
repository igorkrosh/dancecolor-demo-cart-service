<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\catalog\JsonCatalogRepository;
use App\shared\json\InvalidDataException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class JsonCatalogRepositoryTest extends TestCase
{
    public function testLoadsRealCatalog(): void
    {
        $catalog = (new JsonCatalogRepository($this->catalogPath()))->get();

        self::assertSame(3200, $catalog->product('p1')?->price);
        self::assertSame(10, $catalog->promoCode('sport10')?->percent);
        self::assertSame(7000, $catalog->gift->threshold);
        self::assertSame(5000, $catalog->delivery->freeFrom);
        self::assertCount(2, $catalog->legalEntities);
    }

    public function testInvalidJsonIsRejected(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'catalog');
        if ($file === false) {
            throw new RuntimeException('Не удалось создать временный файл');
        }
        file_put_contents($file, '{');

        try {
            (new JsonCatalogRepository($file))->get();
            self::fail('Ожидалась ошибка чтения каталога');
        } catch (InvalidDataException $exception) {
            self::assertStringContainsString('JSON', $exception->getMessage());
        } finally {
            unlink($file);
        }
    }

    private function catalogPath(): string
    {
        return dirname(__DIR__, 2) . '/data/catalog.json';
    }
}
