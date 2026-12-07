<?php

declare(strict_types=1);

namespace App\customer;

use App\shared\http\Authenticator;
use yii\web\Session;

final class SessionAuthenticator implements AuthSession, Authenticator
{
    private const CUSTOMER_ID = 'customer_id';

    public function __construct(private readonly Session $session)
    {
    }

    public function customerId(): ?string
    {
        $id = $this->session->get(self::CUSTOMER_ID);

        return is_string($id) && $id !== '' ? $id : null;
    }

    public function login(string $customerId): void
    {
        $this->session->regenerateID(true);
        $this->session->set(self::CUSTOMER_ID, $customerId);
    }

    public function logout(): void
    {
        $this->session->remove(self::CUSTOMER_ID);
        $this->session->regenerateID(true);
    }
}
