<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\customer\AuthSession;

final class InMemoryAuthSession implements AuthSession
{
    public ?string $id = null;

    public int $loginCount = 0;

    public function customerId(): ?string
    {
        return $this->id;
    }

    public function login(string $customerId): void
    {
        $this->id = $customerId;
        $this->loginCount++;
    }

    public function logout(): void
    {
        $this->id = null;
    }
}
