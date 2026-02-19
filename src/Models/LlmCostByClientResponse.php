<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostByClientResponse
{
    /**
     * @param LlmCostByClient[] $data
     */
    public function __construct(
        public readonly array $data,
        public readonly LlmCostSummaryMeta $meta,
    ) {
    }
}
