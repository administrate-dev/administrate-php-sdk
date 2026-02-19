<?php

declare(strict_types=1);

namespace Administrate;

use Administrate\Models\BaseModel;
use Administrate\Models\PaginationMeta;

/**
 * @template T of BaseModel
 * @implements \IteratorAggregate<int, T>
 */
class CursorIterator implements \IteratorAggregate
{
    private readonly int $startPage;
    private readonly array $params;

    /**
     * @param class-string<T> $modelClass
     */
    public function __construct(
        private readonly Transport $transport,
        private readonly string $path,
        private readonly string $modelClass,
        array $params = [],
    ) {
        $this->startPage = $params['page'] ?? 1;
        unset($params['page']);
        $this->params = $params;
    }

    /**
     * @return \Generator<int, T>
     */
    public function getIterator(): \Generator
    {
        $page = $this->startPage;

        do {
            $result = $this->fetchPage($page);
            yield from $result->data;
            $page++;
        } while ($result->hasMore());
    }

    /**
     * @return Page<T>
     */
    public function firstPage(): Page
    {
        return $this->fetchPage($this->startPage);
    }

    /**
     * @return Page<T>
     */
    private function fetchPage(int $page): Page
    {
        $params = array_merge($this->params, ['page' => $page]);
        $response = $this->transport->get($this->path, $params);
        $body = json_decode((string) $response->getBody(), true);

        $modelClass = $this->modelClass;
        $data = array_map(
            fn(array $item) => new $modelClass($item),
            $body['data'] ?? [],
        );
        $meta = new PaginationMeta($body['meta'] ?? []);

        return new Page($data, $meta);
    }
}
