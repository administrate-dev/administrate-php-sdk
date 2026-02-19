<?php

declare(strict_types=1);

namespace Administrate;

use Administrate\Exceptions\ConnectionException;
use Administrate\Exceptions\TimeoutException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\ResponseInterface;

class Transport
{
    private readonly ClientInterface $client;
    private readonly string $baseUrl;

    public function __construct(
        private readonly string $apiKey,
        string $baseUrl = Constants::DEFAULT_BASE_URL,
        private readonly int $timeout = Constants::DEFAULT_TIMEOUT,
        private readonly int $maxRetries = Constants::DEFAULT_MAX_RETRIES,
        ?ClientInterface $client = null,
    ) {
        $this->baseUrl = rtrim($baseUrl, '/') . '/api/' . Constants::API_VERSION;
        $this->client = $client ?? new GuzzleClient([
            'timeout' => $this->timeout,
            'connect_timeout' => $this->timeout,
            'http_errors' => false,
        ]);
    }

    public function get(string $path, array $params = []): ResponseInterface
    {
        return $this->request('GET', $path, params: $params);
    }

    public function post(string $path, array $json = []): ResponseInterface
    {
        return $this->request('POST', $path, json: $json);
    }

    public function patch(string $path, array $json = []): ResponseInterface
    {
        return $this->request('PATCH', $path, json: $json);
    }

    public function delete(string $path): ResponseInterface
    {
        return $this->request('DELETE', $path);
    }

    public function request(string $method, string $path, array $params = [], array $json = []): ResponseInterface
    {
        $url = $this->baseUrl . '/' . ltrim($path, '/');

        if ($params) {
            $url .= '?' . http_build_query($params);
        }

        $headers = $this->defaultHeaders();
        $body = null;

        if ($json && in_array($method, ['POST', 'PATCH', 'PUT'], true)) {
            $body = json_encode($json);
        }

        $lastException = null;

        for ($attempt = 0; $attempt <= $this->maxRetries; $attempt++) {
            try {
                $request = new Request($method, $url, $headers, $body);
                $response = $this->client->sendRequest($request);
                $status = $response->getStatusCode();

                if ($status >= 200 && $status < 300) {
                    return $response;
                }

                // Retry on 429 or 5xx
                if ($attempt < $this->maxRetries && ($status === 429 || $status >= 500)) {
                    $this->sleep($this->backoffDelay($attempt, $response));
                    $response->getBody()->rewind();
                    continue;
                }

                ErrorHandler::raiseForStatus($response);
            } catch (ConnectException $e) {
                $lastException = $e;
                if ($attempt < $this->maxRetries) {
                    $this->sleep($this->backoffDelay($attempt));
                    continue;
                }

                if ($this->isTimeout($e)) {
                    throw new TimeoutException('Request timed out: ' . $e->getMessage(), 0, $e);
                }
                throw new ConnectionException('Connection failed: ' . $e->getMessage(), 0, $e);
            } catch (TransferException $e) {
                throw new ConnectionException('Request failed: ' . $e->getMessage(), 0, $e);
            }
        }

        if ($lastException) {
            if ($this->isTimeout($lastException)) {
                throw new TimeoutException('Request timed out: ' . $lastException->getMessage(), 0, $lastException);
            }
            throw new ConnectionException('Connection failed: ' . $lastException->getMessage(), 0, $lastException);
        }

        throw new ConnectionException('Request failed after retries');
    }

    private function defaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'User-Agent' => 'administrate-php/' . Constants::SDK_VERSION,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    private function backoffDelay(int $attempt, ?ResponseInterface $response = null): float
    {
        if ($response && $response->getStatusCode() === 429) {
            $retryAfter = $response->getHeaderLine('Retry-After');
            if ($retryAfter !== '') {
                return (float) $retryAfter;
            }
        }

        return 0.5 * (2 ** $attempt);
    }

    private function isTimeout(ConnectException $e): bool
    {
        $message = strtolower($e->getMessage());
        return str_contains($message, 'timed out') || str_contains($message, 'timeout');
    }

    protected function sleep(float $seconds): void
    {
        usleep((int) ($seconds * 1_000_000));
    }
}
