<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmProviderMetrics extends BaseModel
{
    public readonly ?int $total_cost_cents;
    public readonly ?int $total_tokens;
    public readonly ?int $total_requests;
}
