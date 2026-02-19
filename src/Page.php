<?php

declare(strict_types=1);

namespace Administrate;

use Administrate\Models\PaginationMeta;

/**
 * @template T
 * @implements \IteratorAggregate<int, T>
 */
class Page implements \IteratorAggregate, \Countable
{
    /**
     * @param T[] $data
     */
    public function __construct(
        public readonly array $data,
        public readonly PaginationMeta $meta,
    ) {
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->data);
    }

    public function count(): int
    {
        return count($this->data);
    }

    public function hasMore(): bool
    {
        return $this->meta->has_more ?? false;
    }
}
