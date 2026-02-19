<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostByClient extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?int $cost_cents;
    public readonly ?int $tokens;
}
