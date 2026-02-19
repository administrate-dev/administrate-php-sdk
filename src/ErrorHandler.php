<?php

declare(strict_types=1);

namespace Administrate;

use Administrate\Exceptions\ApiException;
use Administrate\Exceptions\AuthenticationException;
use Administrate\Exceptions\InternalServerException;
use Administrate\Exceptions\NotFoundException;
use Administrate\Exceptions\PermissionDeniedException;
use Administrate\Exceptions\RateLimitException;
use Administrate\Exceptions\ValidationException;
use Psr\Http\Message\ResponseInterface;

final class ErrorHandler
{
    private const STATUS_MAP = [
        401 => AuthenticationException::class,
        403 => PermissionDeniedException::class,
        404 => NotFoundException::class,
        422 => ValidationException::class,
    ];

    public static function raiseForStatus(ResponseInterface $response): void
    {
        $status = $response->getStatusCode();

        if ($status >= 200 && $status < 300) {
            return;
        }

        $body = (string) $response->getBody();
        $decoded = json_decode($body, true);
        $message = $decoded['error'] ?? $response->getReasonPhrase();

        if ($status === 429) {
            $retryAfter = $response->getHeaderLine('Retry-After');
            throw new RateLimitException(
                $message,
                $status,
                $decoded ?? $body,
                $retryAfter !== '' ? (float) $retryAfter : null,
            );
        }

        $class = self::STATUS_MAP[$status] ?? null;
        if ($class) {
            throw new $class($message, $status, $decoded ?? $body);
        }

        if ($status >= 500) {
            throw new InternalServerException($message, $status, $decoded ?? $body);
        }

        throw new ApiException($message, $status, $decoded ?? $body);
    }
}
