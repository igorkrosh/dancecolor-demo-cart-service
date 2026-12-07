<?php

declare(strict_types=1);

namespace App\customer\Model;

use App\shared\json\Field;

final class Customer
{
    public function __construct(
        public readonly string $id,
        public readonly string $email,
        public readonly string $name,
        public readonly string $passwordHash,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        return new self(
            Field::string($row, 'id'),
            Field::string($row, 'email'),
            Field::string($row, 'name'),
            Field::string($row, 'password_hash'),
        );
    }
}
