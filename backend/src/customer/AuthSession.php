<?php

declare(strict_types=1);

namespace App\customer;

interface AuthSession
{
    public function customerId(): ?string;

    public function login(string $customerId): void;

    public function logout(): void;
}
