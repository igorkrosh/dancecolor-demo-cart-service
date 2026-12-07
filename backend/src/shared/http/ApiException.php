<?php

declare(strict_types=1);

namespace App\shared\http;

use RuntimeException;

final class ApiException extends RuntimeException
{
    /**
     * @param array<string, mixed> $details
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly string $errorCode,
        string $message,
        public readonly array $details = [],
    ) {
        parent::__construct($message);
    }

    /**
     * @param array<string, mixed> $details
     */
    public static function validation(string $message, array $details = []): self
    {
        return new self(400, 'validation_error', $message, $details);
    }

    public static function unauthorized(string $message): self
    {
        return new self(401, 'unauthorized', $message);
    }

    /**
     * @param array<string, mixed> $details
     */
    public static function unprocessable(string $code, string $message, array $details = []): self
    {
        return new self(422, $code, $message, $details);
    }
}
