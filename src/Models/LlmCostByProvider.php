<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmCostByProvider extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $provider_type;
    public readonly ?int $cost_cents;
    public readonly ?int $tokens;
    public readonly ?int $requests;
}
