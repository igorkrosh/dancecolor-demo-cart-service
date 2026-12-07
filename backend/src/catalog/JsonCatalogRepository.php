<?php

declare(strict_types=1);

namespace App\catalog;

use App\catalog\Model\Catalog;
use App\shared\json\InvalidDataException;
use JsonException;
use RuntimeException;

final class JsonCatalogRepository implements CatalogRepository
{
    private ?Catalog $catalog = null;

    public function __construct(private readonly string $path)
    {
    }

    public function get(): Catalog
    {
        if ($this->catalog !== null) {
            return $this->catalog;
        }

        if (!is_file($this->path)) {
            throw new RuntimeException(sprintf('Файл каталога "%s" не найден', $this->path));
        }

        $raw = file_get_contents($this->path);
        if ($raw === false) {
            throw new RuntimeException(sprintf('Не удалось прочитать каталог "%s"', $this->path));
        }

        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new InvalidDataException('Каталог содержит некорректный JSON', 0, $exception);
        }

        if (!is_array($data)) {
            throw new InvalidDataException('Каталог должен быть JSON-объектом');
        }

        $this->catalog = Catalog::fromArray($data);

        return $this->catalog;
    }
}
