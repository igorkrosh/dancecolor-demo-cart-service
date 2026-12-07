<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class Category
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $parentId,
        public readonly bool $hidden,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::string($row, 'id'),
            Field::string($row, 'name'),
            Field::nullableString($row, 'parent_id'),
            Field::bool($row, 'hidden'),
        );
    }
}
