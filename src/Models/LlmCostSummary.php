<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostSummary extends BaseModel
{
    public readonly ?int $total_cost_cents;
    public readonly ?int $total_tokens;
    public readonly ?int $total_input_tokens;
    public readonly ?int $total_output_tokens;
    public readonly ?int $total_requests;
    public readonly ?int $providers_count;
}
