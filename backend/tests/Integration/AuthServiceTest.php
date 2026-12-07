<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\customer\AuthService;
use App\customer\JsonCustomerRepository;
use App\Tests\Support\InMemoryAuthSession;
use PHPUnit\Framework\TestCase;

final class AuthServiceTest extends TestCase
{
    public function testLoginStoresCustomerInSession(): void
    {
        $session = new InMemoryAuthSession();
        $service = new AuthService(
            new JsonCustomerRepository(dirname(__DIR__, 2) . '/data/customers.json'),
            $session,
        );

        $customer = $service->login('Customer@Example.com', 'demo123');

        self::assertNotNull($customer);
        self::assertSame('c1', $customer->id);
        self::assertSame('c1', $session->id);
        self::assertSame('c1', $service->current()?->id);
    }

    public function testWrongPasswordDoesNotCreateSession(): void
    {
        $session = new InMemoryAuthSession();
        $service = new AuthService(
            new JsonCustomerRepository(dirname(__DIR__, 2) . '/data/customers.json'),
            $session,
        );

        self::assertNull($service->login('customer@example.com', 'wrong'));
        self::assertNull($session->id);
        self::assertNull($service->current());
    }

    public function testLogoutClearsSession(): void
    {
        $session = new InMemoryAuthSession();
        $service = new AuthService(
            new JsonCustomerRepository(dirname(__DIR__, 2) . '/data/customers.json'),
            $session,
        );
        $service->login('customer@example.com', 'demo123');

        $service->logout();

        self::assertNull($session->id);
        self::assertNull($service->current());
    }
}
