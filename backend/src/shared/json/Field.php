<?php

declare(strict_types=1);

namespace App\shared\json;

final class Field
{
    /**
     * @param array<string, mixed> $data
     * @return list<array<string, mixed>>
     */
    public static function rows(array $data, string $key): array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть списком', $key));
        }

        $rows = [];
        foreach ($value as $index => $row) {
            if (!is_array($row)) {
                throw new InvalidDataException(sprintf('Элемент %s[%d] должен быть объектом', $key, $index));
            }
            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function object(array $data, string $key): array
    {
        $value = $data[$key] ?? null;
        if (!is_array($value) || array_is_list($value)) {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть объектом', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function string(array $row, string $key): string
    {
        $value = $row[$key] ?? null;
        if (!is_string($value) || $value === '') {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть непустой строкой', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function nullableString(array $row, string $key): ?string
    {
        $value = $row[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_string($value) || $value === '') {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть строкой или null', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function int(array $row, string $key, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX): int
    {
        $value = $row[$key] ?? null;
        if (!is_int($value)) {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть целым числом', $key));
        }
        if ($value < $min || $value > $max) {
            throw new InvalidDataException(sprintf('Поле "%s" вне допустимого диапазона', $key));
        }

        return $value;
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function nullableInt(array $row, string $key, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX): ?int
    {
        if (!array_key_exists($key, $row) || $row[$key] === null) {
            return null;
        }

        return self::int($row, $key, $min, $max);
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function bool(array $row, string $key, bool $default = false): bool
    {
        if (!array_key_exists($key, $row) || $row[$key] === null) {
            return $default;
        }
        if (!is_bool($row[$key])) {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть булевым', $key));
        }

        return $row[$key];
    }

    /**
     * @param array<string, mixed> $row
     * @return list<string>
     */
    public static function stringList(array $row, string $key): array
    {
        $value = $row[$key] ?? null;
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidDataException(sprintf('Поле "%s" должно быть списком строк', $key));
        }

        $result = [];
        foreach ($value as $item) {
            if (!is_string($item) || $item === '') {
                throw new InvalidDataException(sprintf('Поле "%s" должно быть списком непустых строк', $key));
            }
            $result[] = $item;
        }

        return $result;
    }
}
