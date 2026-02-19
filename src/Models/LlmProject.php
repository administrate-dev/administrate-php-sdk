<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmProject extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $external_id;
    public readonly ?string $name;
    public readonly ?string $client_id;
    public readonly ?string $client_name;
    public readonly ?int $total_cost_cents;
    public readonly ?int $total_tokens;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
}
