<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\Field;

final class LegalEntity
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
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
        );
    }
}
