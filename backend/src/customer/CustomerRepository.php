<?php

declare(strict_types=1);

namespace App\customer;

use App\customer\Model\Customer;

interface CustomerRepository
{
    public function findByEmail(string $email): ?Customer;

    public function findById(string $id): ?Customer;
}
