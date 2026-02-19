<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostByProviderResponse
{
    /**
     * @param LlmCostByProvider[] $data
     */
    public function __construct(
        public readonly array $data,
        public readonly LlmCostSummaryMeta $meta,
    ) {
    }
}
