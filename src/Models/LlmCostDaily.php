<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostDaily extends BaseModel
{
    public readonly ?string $date;
    public readonly ?int $cost_cents;
    public readonly ?int $tokens;
}
