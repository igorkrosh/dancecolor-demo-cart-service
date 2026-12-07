<?php

declare(strict_types=1);

namespace App\catalog\Model;

use App\shared\json\InvalidDataException;
use DateTimeImmutable;

final class DateRange
{
    private function __construct(
        public readonly string $from,
        public readonly string $to,
    ) {
    }

    public static function fromStrings(string $from, string $to): self
    {
        self::assertDate($from);
        self::assertDate($to);
        if ($from > $to) {
            throw new InvalidDataException(sprintf('Дата начала %s позже даты конца %s', $from, $to));
        }

        return new self($from, $to);
    }

    public function contains(string $date): bool
    {
        return $date >= $this->from && $date <= $this->to;
    }

    private static function assertDate(string $value): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($parsed === false || $parsed->format('Y-m-d') !== $value) {
            throw new InvalidDataException(sprintf('Некорректная дата "%s"', $value));
        }
    }
}
