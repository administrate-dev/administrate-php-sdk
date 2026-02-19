<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\BaseModel;
use Administrate\Transport;

abstract class BaseResource
{
    public function __construct(
        protected readonly Transport $transport,
    ) {
    }

    /**
     * @template T of BaseModel
     * @param class-string<T> $modelClass
     * @return CursorIterator<T>
     */
    protected function listResource(string $path, string $modelClass, array $params = []): CursorIterator
    {
        return new CursorIterator($this->transport, $path, $modelClass, $params);
    }

    /**
     * @template T of BaseModel
     * @param class-string<T> $modelClass
     * @return T
     */
    protected function getRequest(string $path, string $modelClass): BaseModel
    {
        $response = $this->transport->get($path);
        $body = $this->decodeResponse($response);
        return new $modelClass($body['data']);
    }

    /**
     * @template T of BaseModel
     * @param class-string<T> $modelClass
     * @return T
     */
    protected function postRequest(string $path, string $modelClass, array $body): BaseModel
    {
        $response = $this->transport->post($path, $body);
        $decoded = $this->decodeResponse($response);
        return new $modelClass($decoded['data']);
    }

    /**
     * @template T of BaseModel
     * @param class-string<T> $modelClass
     * @return T
     */
    protected function patchRequest(string $path, string $modelClass, array $body): BaseModel
    {
        $response = $this->transport->patch($path, $body);
        $decoded = $this->decodeResponse($response);
        return new $modelClass($decoded['data']);
    }

    protected function deleteRequest(string $path): void
    {
        $this->transport->delete($path);
    }

    protected function decodeResponse(\Psr\Http\Message\ResponseInterface $response): array
    {
        return json_decode((string) $response->getBody(), true) ?? [];
    }
}
