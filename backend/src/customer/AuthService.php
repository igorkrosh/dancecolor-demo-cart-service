<?php

declare(strict_types=1);

namespace App\customer;

use App\customer\Model\Customer;

final class AuthService
{
    public function __construct(
        private readonly CustomerRepository $customers,
        private readonly AuthSession $session,
    ) {
    }

    public function login(string $email, string $password): ?Customer
    {
        $customer = $this->customers->findByEmail(trim($email));
        if ($customer === null || !password_verify($password, $customer->passwordHash)) {
            return null;
        }

        $this->session->login($customer->id);

        return $customer;
    }

    public function current(): ?Customer
    {
        $customerId = $this->session->customerId();

        return $customerId === null ? null : $this->customers->findById($customerId);
    }

    public function logout(): void
    {
        $this->session->logout();
    }
}
