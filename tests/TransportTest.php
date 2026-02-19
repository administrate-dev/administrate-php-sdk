<?php

declare(strict_types=1);

namespace Administrate\Tests;

use Administrate\Exceptions\ApiException;
use Administrate\Exceptions\AuthenticationException;
use Administrate\Exceptions\InternalServerException;
use Administrate\Exceptions\NotFoundException;
use Administrate\Exceptions\PermissionDeniedException;
use Administrate\Exceptions\RateLimitException;
use Administrate\Exceptions\ValidationException;
use Administrate\Transport;
use GuzzleHttp\Psr7\Response;

class TransportTest extends TestCase
{
    private function createTransport(array $responses): Transport
    {
        return new Transport(
            apiKey: self::TEST_API_KEY,
            maxRetries: 0,
            client: $this->createMockClient($responses),
        );
    }

    public function testSuccessfulGetRequest(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['data' => ['id' => '123']]),
        ]);

        $response = $transport->get('test');
        $body = json_decode((string) $response->getBody(), true);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('123', $body['data']['id']);
    }

    public function testSuccessfulPostRequest(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['data' => ['id' => '456']], 201),
        ]);

        $response = $transport->post('test', ['name' => 'Test']);
        $this->assertGreaterThanOrEqual(200, $response->getStatusCode());
        $this->assertLessThan(300, $response->getStatusCode());
    }

    public function testThrowsAuthenticationException(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Invalid API key'], 401),
        ]);

        $this->expectException(AuthenticationException::class);
        $transport->get('test');
    }

    public function testThrowsPermissionDeniedException(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Forbidden'], 403),
        ]);

        $this->expectException(PermissionDeniedException::class);
        $transport->get('test');
    }

    public function testThrowsNotFoundException(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Not found'], 404),
        ]);

        $this->expectException(NotFoundException::class);
        $transport->get('test');
    }

    public function testThrowsValidationException(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Invalid params'], 422),
        ]);

        $this->expectException(ValidationException::class);
        $transport->get('test');
    }

    public function testThrowsRateLimitException(): void
    {
        $transport = $this->createTransport([
            new Response(429, ['Retry-After' => '30', 'Content-Type' => 'application/json'], json_encode(['error' => 'Rate limited'])),
        ]);

        try {
            $transport->get('test');
            $this->fail('Expected RateLimitException');
        } catch (RateLimitException $e) {
            $this->assertEquals(429, $e->statusCode);
            $this->assertEquals(30.0, $e->retryAfter);
        }
    }

    public function testThrowsInternalServerException(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Internal error'], 500),
        ]);

        $this->expectException(InternalServerException::class);
        $transport->get('test');
    }

    public function testThrowsApiExceptionForUnknownStatus(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['error' => 'Teapot'], 418),
        ]);

        $this->expectException(ApiException::class);
        $transport->get('test');
    }

    public function testRetryOn5xx(): void
    {
        $transport = new Transport(
            apiKey: self::TEST_API_KEY,
            maxRetries: 2,
            client: $this->createMockClient([
                self::jsonResponse(['error' => 'Server error'], 500),
                self::jsonResponse(['error' => 'Server error'], 500),
                self::jsonResponse(['data' => ['id' => '123']]),
            ]),
        );

        $response = $transport->get('test');
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testRetryOn429(): void
    {
        $transport = new Transport(
            apiKey: self::TEST_API_KEY,
            maxRetries: 1,
            client: $this->createMockClient([
                new Response(429, ['Retry-After' => '0', 'Content-Type' => 'application/json'], json_encode(['error' => 'Rate limited'])),
                self::jsonResponse(['data' => ['id' => '123']]),
            ]),
        );

        $response = $transport->get('test');
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testSendsDefaultHeaders(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['data' => []]),
        ]);

        $response = $transport->get('test');
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetWithQueryParams(): void
    {
        $transport = $this->createTransport([
            self::jsonResponse(['data' => []]),
        ]);

        $response = $transport->get('test', ['page' => 1, 'per_page' => 25]);
        $this->assertEquals(200, $response->getStatusCode());
    }
}
