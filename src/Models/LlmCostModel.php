<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostModel extends BaseModel
{
    public readonly ?string $model;
    public readonly ?int $cost_cents;
    public readonly ?int $tokens;
    public readonly ?int $requests;
}
