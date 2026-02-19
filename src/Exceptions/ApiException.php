<?php

declare(strict_types=1);

namespace Administrate\Exceptions;

class ApiException extends AdministrateException
{
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly mixed $body = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }
}
