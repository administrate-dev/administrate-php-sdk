<?php

declare(strict_types=1);

namespace Administrate\Tests;

use Administrate\Administrate;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    protected const TEST_API_KEY = 'sk_live_test_key_123';

    protected function createMockClient(array $responses): Client
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        return new Client([
            'handler' => $handlerStack,
            'http_errors' => false,
        ]);
    }

    protected function createAdministrate(array $responses): Administrate
    {
        return new Administrate(
            apiKey: self::TEST_API_KEY,
            client: $this->createMockClient($responses),
        );
    }

    protected static function jsonResponse(array $data, int $status = 200, array $headers = []): Response
    {
        return new Response(
            $status,
            array_merge(['Content-Type' => 'application/json'], $headers),
            json_encode($data),
        );
    }

    protected static function paginatedResponse(array $items, int $page = 1, int $totalPages = 1, bool $hasMore = false): Response
    {
        return self::jsonResponse([
            'data' => $items,
            'meta' => [
                'page' => $page,
                'per_page' => 25,
                'total' => count($items),
                'total_pages' => $totalPages,
                'has_more' => $hasMore,
            ],
        ]);
    }
}
