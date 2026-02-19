<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostSummaryResponse
{
    public function __construct(
        public readonly LlmCostSummaryData $data,
        public readonly LlmCostSummaryMeta $meta,
    ) {
    }
}
