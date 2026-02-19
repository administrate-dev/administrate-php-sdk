<?php

declare(strict_types=1);

namespace Administrate\Exceptions;

class RateLimitException extends ApiException
{
    public function __construct(
        string $message,
        int $statusCode,
        mixed $body = null,
        public readonly ?float $retryAfter = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $body, $previous);
    }
}
