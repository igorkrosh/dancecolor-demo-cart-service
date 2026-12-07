<?php

declare(strict_types=1);

namespace App\customer;

use App\customer\Model\Customer;
use App\shared\json\InvalidDataException;
use JsonException;
use RuntimeException;

final class JsonCustomerRepository implements CustomerRepository
{
    /**
     * @var list<Customer>|null
     */
    private ?array $customers = null;

    public function __construct(private readonly string $path)
    {
    }

    public function findByEmail(string $email): ?Customer
    {
        $needle = mb_strtolower($email);
        foreach ($this->all() as $customer) {
            if (mb_strtolower($customer->email) === $needle) {
                return $customer;
            }
        }

        return null;
    }

    public function findById(string $id): ?Customer
    {
        foreach ($this->all() as $customer) {
            if ($customer->id === $id) {
                return $customer;
            }
        }

        return null;
    }

    /**
     * @return list<Customer>
     */
    private function all(): array
    {
        if ($this->customers !== null) {
            return $this->customers;
        }

        if (!is_file($this->path)) {
            throw new RuntimeException(sprintf('Файл покупателей "%s" не найден', $this->path));
        }

        $raw = file_get_contents($this->path);
        if ($raw === false) {
            throw new RuntimeException(sprintf('Не удалось прочитать покупателей "%s"', $this->path));
        }

        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new InvalidDataException('Файл покупателей содержит некорректный JSON', 0, $exception);
        }

        if (!is_array($data) || !array_is_list($data)) {
            throw new InvalidDataException('Файл покупателей должен быть списком');
        }

        $customers = [];
        $ids = [];
        $emails = [];
        foreach ($data as $row) {
            if (!is_array($row)) {
                throw new InvalidDataException('Покупатель должен быть объектом');
            }
            $customer = Customer::fromArray($row);
            if (isset($ids[$customer->id])) {
                throw new InvalidDataException(sprintf('Покупатель "%s" указан дважды', $customer->id));
            }
            $email = mb_strtolower($customer->email);
            if (isset($emails[$email])) {
                throw new InvalidDataException(sprintf('Email "%s" указан дважды', $customer->email));
            }
            $ids[$customer->id] = true;
            $emails[$email] = true;
            $customers[] = $customer;
        }

        $this->customers = $customers;

        return $this->customers;
    }
}
