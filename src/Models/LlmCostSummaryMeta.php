<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostSummaryMeta extends BaseModel
{
    public readonly ?string $start_date;
    public readonly ?string $end_date;
}
