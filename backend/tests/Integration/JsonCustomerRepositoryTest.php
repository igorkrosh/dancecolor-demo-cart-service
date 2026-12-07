<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\customer\JsonCustomerRepository;
use PHPUnit\Framework\TestCase;

final class JsonCustomerRepositoryTest extends TestCase
{
    public function testFindsDemoCustomerCaseInsensitively(): void
    {
        $repository = new JsonCustomerRepository(dirname(__DIR__, 2) . '/data/customers.json');

        $customer = $repository->findByEmail('CUSTOMER@example.com');

        self::assertNotNull($customer);
        self::assertSame('c1', $customer->id);
        self::assertSame('customer@example.com', $customer->email);
        self::assertTrue(password_verify('demo123', $customer->passwordHash));
        self::assertFalse(password_verify('wrong', $customer->passwordHash));
    }

    public function testFindsByIdAndReturnsNullForUnknown(): void
    {
        $repository = new JsonCustomerRepository(dirname(__DIR__, 2) . '/data/customers.json');

        self::assertSame('c1', $repository->findById('c1')?->id);
        self::assertNull($repository->findById('nope'));
        self::assertNull($repository->findByEmail('nobody@example.com'));
    }
}
